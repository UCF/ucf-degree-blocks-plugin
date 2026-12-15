=== UCF Degree Blocks ===
Contributors: ucfwebcom
Requires at least: 6.6
Tested up to: 6.8
Stable tag: 1.0.0-alpha.1
Requires PHP: 8.1
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

UCF degree journey blocks for the block editor: a Degree Finder and a Degree List fed by the UCF Search Service.


== Description ==

Degree journey blocks for UCF sites. The blocks appear in the **UCF** category of the block inserter.

* **Degree Finder** (`ucf-degrees/degree-finder`): Helps visitors find a degree by degree type and interests, then sends them to degree search.
* **Degree List** (`ucf-degrees/degree-list`): Programs from the UCF Search Service, filtered by college, department and program type, each linking to its profile page.

The blocks are styled for the UCF WordPress block theme (UCF/ucf-wordpress-block-theme) and take their colors and type from it.

= Settings =

Both blocks work without configuration. A site can change their defaults with filters:

* `ucf_degrees_degree_finder_settings`: `searchUrl`, the degree search page the finder sends visitors to (default `https://www.ucf.edu/degree-search/`), and optionally `apiRoot`.
* `ucf_degrees_degree_list_settings`: `apiRoot`, the UCF Search Service API (default `https://search.cm.ucf.edu/api/v1/`); `cacheHours`, how long a list's programs are kept (default 1); `timeout`, seconds to wait for each page (default 5).


== Installation ==

= Manual installation =
1. Download the latest release from GitHub (https://github.com/UCF/ucf-degree-blocks-plugin/releases) and unzip it into `wp-content/plugins/`.
2. Activate the plugin under **Plugins**.

= Composer installation =
1. Run `composer require ucf/ucf-degree-blocks-plugin`. The package is on Packagist (https://packagist.org/packages/ucf/ucf-degree-blocks-plugin).
2. Activate the plugin under **Plugins**.

= WP CLI installation =
1. `wp plugin install https://github.com/UCF/ucf-degree-blocks-plugin/archive/main.zip --activate`.

Requires WordPress 6.6 and PHP 8.1.


== Changelog ==

= 1.0.0-alpha.1 =
* Added the `ucf-degrees` blocks (Degree List, Degree Finder) from `@ucf/components` v1.0.0-alpha.2.
* Updated package meta; removed the old Packagist workflow.

= 0.0.0 =
* Plugin set up as the release repo for the `ucf-degrees` blocks. No blocks released yet.


== Upgrade Notice ==

n/a


== Development ==

The blocks are built in UCF/ucf-react-component-library, not here. Its release workflow writes them into `blocks/` and opens a pull request in this repo. Don't edit `blocks/`: the next release overwrites it. See README.md.
