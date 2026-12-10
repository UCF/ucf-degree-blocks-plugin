# UCF Degree Blocks

UCF degree journey blocks for the block editor: a Degree Finder and a Degree List fed by the UCF Search Service.

This repo is the WordPress plugin the blocks ship in. The blocks themselves are built in
[UCF/ucf-react-component-library](https://github.com/UCF/ucf-react-component-library), where they
are the `ucf-degrees` plugin (`plugins/ucf-degrees/`). For what the plugin does and how to install
it, see [readme.txt](readme.txt).

| Block | Name |
| ----- | ---- |
| Degree Finder | `ucf-degrees/degree-finder` |
| Degree List | `ucf-degrees/degree-list` |

## What is in this repo

| File | What it is |
| ---- | ---------- |
| `ucf-degree-blocks-plugin.php` | The plugin's main file: its header, and the line that loads `blocks/ucf-degrees.php`. |
| `blocks/` | The built blocks. Generated; written by the library's release. |
| `readme.txt` | The WordPress readme: description, installation, changelog. |
| `composer.json` | The Composer package `ucf/ucf-degree-blocks-plugin`, served by UCF's Packagist ([UCF/ucf-packagist](https://github.com/UCF/ucf-packagist)). |
| `.github/workflows/trigger-packagist-update.yml` | On a published release, asks UCF's Packagist to rebuild this package. |

**`blocks/` is generated.** The library's release workflow replaces the folder and opens a pull
request here. Any edit made to it in this repo is overwritten by the next release: fix the
block in the library instead. Until the first release is merged, `blocks/` doesn't exist and the
plugin activates with no blocks.

## Working on the blocks locally

From the library, with `WP_CONTENT_DIR` in its `.env` pointing at your WordPress's `wp-content`:

```sh
npm run setup          # clones this repo into wp-content/plugins/, if it isn't there
npm run deploy:watch   # rebuilds and writes blocks/ here on every change
```

Activate the plugin and the UCF block theme in WordPress. Don't commit what deploy writes into
`blocks/`; a release does that from a clean build. Check blocks in the editor, not on the front
end: `wp.data.select( 'core/block-editor' ).getBlocks()` in the console, and watch for
"Updated Block". The library's `docs/releasing.md` covers releases and reviewing their pull
requests.

## Releasing this plugin

1. Merge the library's release pull request (its `docs/releasing.md`, "Merging a release pull
   request").
2. Bump `Version:` in `ucf-degree-blocks-plugin.php` and `Stable tag:` in `readme.txt`, and add a changelog entry.
3. Publish a GitHub release tagged with that version. Publishing it rebuilds this package on
   UCF's Packagist, and sites update through Composer.

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).
