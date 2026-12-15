# Manage Filament Content through MCP

The optional MCP server exposes editorial tools from each Laravel application that uses Filament Content. It runs on the same application and database as Filament and uses Streamable HTTP at `/mcp/content`.

## Enable the endpoint

Install the SDK in the Laravel application. Laravel MCP 1.4 requires Laravel 12.41.1 or newer in the Laravel 12 or 13 series. Applications on Laravel 11 can continue using the core package.

```bash
composer require "laravel/mcp:^1.4"
```

Set these variables in the application environment.

```dotenv
FILAMENT_CONTENT_MCP=true
FILAMENT_CONTENT_MCP_WRITE=false
```

If you already published the package config, merge the new `modules.mcp` and `mcp` settings into that file. The defaults also work with the package config. Set `FILAMENT_CONTENT_MCP_PATH` to use a different endpoint. The project's standard config and route cache rebuild applies after changing these settings.

Define the Laravel gates `filament-content.mcp.read` and `filament-content.mcp.write` in your application. Both receive the authenticated user and a collection name. A read grant covers the collection's editorial records, including drafts, private entries, and password-protected content. Use your application's editorial roles and explicitly grant the collections that role may access. These are collection-wide grants. For a multi-tenant application, apply its tenancy middleware and model scopes to the endpoint before granting access. The extra route middleware is configured in `filament-content.mcp.middleware`.

For example, an application that exposes its own `edit-content` gate could grant the core editorial collections as follows.

```php
use App\Models\User;
use Illuminate\Support\Facades\Gate;

$collections = ['entries:blog_post', 'terms:category', 'terms:tag', 'authors'];

Gate::define('filament-content.mcp.read',
    fn (User $user, string $collection): bool =>
        in_array($collection, $collections, true) && $user->can('edit-content'));

Gate::define('filament-content.mcp.write',
    fn (User $user, string $collection): bool =>
        in_array($collection, $collections, true) && $user->can('edit-content'));
```

Enable `FILAMENT_CONTENT_MCP_WRITE=true` when you want the write tools registered. A write requires both grants for its collection. The REST API has separate configuration.

## Connect with a bearer token

Use the default `sanctum` guard with [Laravel Sanctum](https://laravel.com/docs/13.x/sanctum), or set `FILAMENT_CONTENT_MCP_GUARD` to your application's bearer-token guard. With Sanctum, add `HasApiTokens` to the authenticatable user and issue a personal access token belonging to a user with the intended editorial grants. Use your application's token abilities in the gates if different tokens for the same user need different access. Keep the token in a secret store and revoke it from the application when access ends.

### Manage MCP bearer tokens

The MCP dashboard and CLI are separate opt-ins for a Sanctum-backed MCP endpoint. Install Sanctum and apply its personal access token migration if the application hasn't already done so.

```dotenv
FILAMENT_CONTENT_MCP_TOKEN_DASHBOARD=true
FILAMENT_CONTENT_MCP_TOKEN_CLI=true
FILAMENT_CONTENT_MCP_TOKEN_EXPIRATION=1m
```

Use either switch independently. The dashboard adds **MCP tokens** to the Filament Content navigation. Define the `filament-content.mcp.manage-tokens` gate for panel administrators who may issue and revoke MCP tokens across accounts. For Eloquent user providers, the owner picker shows the signed-in user by default and can search for another user by name or email. The selected user's existing MCP read and write grants still govern access to content.

Choose `1m`, `3m`, `12m`, or `never` per token. Durations are calendar months, and `never` leaves the per-token expiry unset. If `sanctum.expiration` sets a global maximum in minutes, all tokens still expire by that earlier time. The dashboard and CLI show the effective expiry. To restrict the available choices, set `filament-content.mcp.tokens.allowed_expirations` in the package config and choose an allowed default.

New tokens are read-only unless you enable **Allow writes** or use `--write`. Copy the bearer token when it is issued. Sanctum stores its hash, and subsequent views and listings show only metadata. The token list includes existing Sanctum tokens with the `filament-content:read` ability. Revocation deletes the selected token so it immediately stops authenticating new requests.

```bash
php artisan filament-content:mcp-token:create 42 "Codex" --expires=3m --write
php artisan filament-content:mcp-token:list
php artisan filament-content:mcp-token:revoke 17
```

The first command takes a user ID. The revoke command takes a token ID from the list. The create command accepts `--plain` to print only the one-time token for scripting.

### Codex CLI and IDE

Supply `FILAMENT_CONTENT_MCP_TOKEN` to the Codex process, then register the server.

```bash
codex mcp add filament-content \
  --url https://cms.example.com/mcp/content \
  --bearer-token-env-var FILAMENT_CONTENT_MCP_TOKEN
codex mcp list
```

Use `/mcp` in Codex to verify the connection. For an OAuth deployment, register the URL without the bearer-token option and run `codex mcp login filament-content`. Configure the OAuth client registration method to match your authorization server. [Codex MCP configuration](https://learn.chatgpt.com/docs/extend/mcp)

### Claude Code

Use this entry in the project's `.mcp.json` and supply `FILAMENT_CONTENT_MCP_TOKEN` to Claude Code. For OAuth, add the HTTP URL with `claude mcp add --transport http filament-content https://cms.example.com/mcp/content` and sign in through `/mcp`. [Claude Code MCP configuration](https://code.claude.com/docs/en/mcp)

```json
{
  "mcpServers": {
    "filament-content": {
      "type": "http",
      "url": "https://cms.example.com/mcp/content",
      "headers": {
        "Authorization": "Bearer ${FILAMENT_CONTENT_MCP_TOKEN}"
      }
    }
  }
}
```

### Claude on the web

In **Connectors**, add a custom web connector with the public HTTPS endpoint. Choose **API key** and **Authorization: Bearer**, or select **OAuth** for individual sign-in. For a pre-registered OAuth client, Claude documents `https://claude.ai/api/mcp/auth_callback` as the callback. Team and Enterprise workspaces may require an owner to add the connector. A shared API key gives everyone using that connector the same grants. [Claude custom connectors](https://support.claude.com/en/articles/11175166-get-started-with-custom-connectors-using-remote-mcp)

Other MCP clients can use the same Streamable HTTP URL with an authorization bearer header or OAuth where supported. A local `.test` URL is reachable from clients on your machine. Hosted clients need a reachable HTTPS deployment.

## Connect with OAuth

### ChatGPT plugins and hosted Codex

In ChatGPT web, go to **Plugins → Add custom MCP server**. Enter the HTTPS URL, select **OAuth**, enter the credentials for a pre-registered client or select a registration method your issuer supports, then create and install the plugin. Copy the exact callback URI displayed on its management page into your issuer's allowlist. The installed plugin can provide MCP tools in the ChatGPT and Codex surfaces supported by your workspace. OpenAI also documents Secure MCP Tunnel for private deployments. [Add a custom MCP server](https://developers.openai.com/api/docs/guides/custom-mcp-server) · [OAuth requirements](https://developers.openai.com/plugins/build/auth)

For an OpenAI-hosted connector, use an existing OAuth provider that supports authorization code with PKCE and resource-bound access tokens. Set the issuer and your application's validating bearer guard.

```dotenv
FILAMENT_CONTENT_MCP_OAUTH=true
FILAMENT_CONTENT_MCP_AUTHORIZATION_SERVER=https://identity.example.com
FILAMENT_CONTENT_MCP_GUARD=mcp-oauth
```

Filament Content publishes the protected-resource metadata and advertises the `mcp:use` scope on its tools. At the issuer, register the full MCP URL, such as `https://cms.example.com/mcp/content`, as the OAuth resource and define `mcp:use`. Configure your guard to verify the token's signature or introspect it, check issuer, expiry, audience for that exact MCP URL, and the required scope. The guard must map the token's verified subject to the appropriate local user, and return no user for invalid tokens. The application gates then determine which content the user can access. [OpenAI's OAuth provider and token validation guidance](https://developers.openai.com/plugins/build/auth)

### First-party Passport OAuth

Set `FILAMENT_CONTENT_MCP_OAUTH=true` and leave `FILAMENT_CONTENT_MCP_AUTHORIZATION_SERVER` unset to use Laravel Passport 13 on the same application. The default guard is `api` in this mode. Set it up with Passport's driver, keys, migrations and `OAuthenticatable` user model. Configure a web login and consent screen, and follow Laravel MCP's authorization view setup. The module registers discovery routes and enforces `mcp:use`.

Pre-register clients with their exact callback URI using Passport's authorization-code client setup. For clients that need automatic registration, opt in with `FILAMENT_CONTENT_MCP_OAUTH_REGISTRATION=true`. Use Passport for clients that accept its standard tokens. Use the external OAuth mode above when resource-bound audiences are required. [Laravel MCP OAuth setup](https://laravel.com/docs/12.x/mcp#oauth-21) · [Passport installation and PKCE](https://laravel.com/docs/13.x/passport)

## Tool reference

| Tool | What it does |
| --- | --- |
| `describe_content` | Lists permitted collections, write access, publication statuses, and supported locales. |
| `list_content` | Lists paginated summaries, with optional text search and up to 50 records per page. |
| `read_content` | Retrieves an editorial record by collection and numeric ID. |
| `save_entry` | Creates or partially updates a registered content type. Supports status, locale, author, taxonomy links, HTML, built-in heading, paragraph and quote blocks, and basic SEO fields. |
| `upload_featured_image` | Uploads and attaches a featured image to an existing blog post. Requires the media module and MCP write access. |
| `remove_featured_image` | Clears the featured image from an existing blog post. Requires the media module and MCP write access. |
| `save_term` | Creates or partially updates a category, tag, or other registered taxonomy term. Supports parents in hierarchical taxonomies. |
| `save_author` | Creates or partially updates an author. |
| `moderate_content` | Changes comment approval or spam status and newsletter subscription status where those modules and the corresponding grants are enabled. |

Use `describe_content` first. Typical collection names are `entries:blog_post`, `terms:category`, `terms:tag` and `authors`. Optional collections are `comments` and `newsletter`. Comment email addresses, newsletter unsubscribe tokens, and password hashes are excluded from responses.

Omit the ID to create a record and pass its ID to update it. New entries default to draft. An entry update preserves omitted fields, including existing editor data and taxonomy links. Set a taxonomy's list to `[]` to remove its links. Entry changes record a revision when revisions are enabled. To change an entry from blocks to rich text, pass an empty `blocks` list along with `body_html`. Use Filament for custom block payloads, custom editor fields, other uploads and permanent record removal.

To attach a featured image, get the blog post ID using `list_content`, then call `upload_featured_image` with `post_id`, `filename`, and `image_base64`. The MCP client reads and encodes the file locally. The server accepts JPEG, PNG, and WebP images up to 4 MiB before encoding, stores them on the configured media disk, and returns the featured image URL. `read_content` also returns that URL with the media module enabled. The previous image stays available for existing revisions.

To clear a featured image, call `remove_featured_image` with `post_id`. The tool returns `featured_image_url` as `null`. The original file stays on the media disk so a revision can restore it. Repeating the call after clearing the image creates no additional revision.

Try a workflow such as “List the categories and authors. Create a draft blog post titled ‘Release Notes’ under the ‘Product’ category, then read it back.”
