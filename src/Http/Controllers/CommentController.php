<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Xentixar\FilamentContent\ContentTypes\BlogPost;
use Xentixar\FilamentContent\Enums\CommentStatus;
use Xentixar\FilamentContent\Models\ContentComment;
use Xentixar\FilamentContent\Models\ContentEntry;

class CommentController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $post = ContentEntry::query()
            ->published()
            ->ofType(BlogPost::slug())
            ->forLocale()
            ->where('slug', $slug)
            ->firstOrFail();

        if ($post->isPasswordProtected() && ! $post->hasPasswordAccess()) {
            abort(403);
        }

        if (! auth()->check() && ! config('filament-content.comments.guest', true)) {
            abort(403);
        }

        $rules = [
            'body' => ['required', 'string', 'max:5000'],
        ];

        if (! auth()->check()) {
            $rules['author_name'] = ['required', 'string', 'max:255'];
            $rules['author_email'] = ['required', 'email', 'max:255'];
        }

        $validated = $request->validate($rules);

        $status = config('filament-content.comments.moderation', true)
            ? CommentStatus::Pending
            : CommentStatus::Approved;

        $user = auth()->user();
        $guestName = $validated['author_name'] ?? 'Guest';
        $guestEmail = $validated['author_email'] ?? null;

        ContentComment::query()->create([
            'content_entry_id' => $post->id,
            'user_id' => auth()->id(),
            'author_name' => $user instanceof Model
                ? (string) ($user->getAttribute('name') ?? $guestName)
                : $guestName,
            'author_email' => $user instanceof Model
                ? ($user->getAttribute('email') ?? $guestEmail)
                : $guestEmail,
            'body' => $validated['body'],
            'status' => $status,
        ]);

        $message = $status === CommentStatus::Approved
            ? 'Comment posted.'
            : 'Comment submitted for moderation.';

        return redirect()
            ->route('filament-content.blog.show', $slug)
            ->with('comment_status', $message);
    }
}
