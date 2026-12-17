# Changelog

All notable changes to this project will be documented in this file. See [commit-and-tag-version](https://github.com/absolute-version/commit-and-tag-version) for commit guidelines.

## [2026.12.17](https://github.com/ucsc/ucsc-custom-functionality/compare/v2026.11.1...v2026.12.17) (2026-12-17)


### ⚠ BREAKING CHANGES

* WordPress does not activate or update the plugin on
PHP below 8.3.

### Features

* add CI gate and raise the minimum PHP version to 8.3 ([#149](https://github.com/ucsc/ucsc-custom-functionality/issues/149)) ([db26a72](https://github.com/ucsc/ucsc-custom-functionality/commit/db26a725e9421a9a2913b13483c72197d16ee010)), closes [#111](https://github.com/ucsc/ucsc-custom-functionality/issues/111)
* **plugin:** add activation, deactivation and uninstall hooks ([#148](https://github.com/ucsc/ucsc-custom-functionality/issues/148)) ([c77c257](https://github.com/ucsc/ucsc-custom-functionality/commit/c77c2575b6778ee47ab2a2633379a97a5ad83a3e))


### Bug Fixes

* **plugin:** declare PHP/WP minimums, Update URI, load text domain ([#144](https://github.com/ucsc/ucsc-custom-functionality/issues/144)) ([a8f6904](https://github.com/ucsc/ucsc-custom-functionality/commit/a8f690482e772c32f23770b33397f8aa030cf8c1)), closes [#27](https://github.com/ucsc/ucsc-custom-functionality/issues/27) [#110](https://github.com/ucsc/ucsc-custom-functionality/issues/110)

## [2026.11.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v26.10.7...v2026.11.1) (2026-11-07)


### ⚠ BREAKING CHANGES

* **templates:** stop pinning template parts to ucsc-2022 (#143)

### Bug Fixes

* **news:** fall back to 9 posts when the saved count is unusable ([4b9bd57](https://github.com/ucsc/ucsc-custom-functionality/commit/4b9bd57050e67c1b74d44f239fab6a5b58586d6a)), closes [#106](https://github.com/ucsc/ucsc-custom-functionality/issues/106)
* **release:** replace local version updater with npm package ([#147](https://github.com/ucsc/ucsc-custom-functionality/issues/147)) ([9b88c74](https://github.com/ucsc/ucsc-custom-functionality/commit/9b88c74bfa508d9c41c503b36b6e8d5727ab969b))
* **settings:** read plugin header from UCSC_DIR, not a fixed path ([8e002ae](https://github.com/ucsc/ucsc-custom-functionality/commit/8e002ae90738edaea19292cd75d208dfbfae4112)), closes [#106](https://github.com/ucsc/ucsc-custom-functionality/issues/106)
* **templates:** stop pinning template parts to ucsc-2022 ([#143](https://github.com/ucsc/ucsc-custom-functionality/issues/143)) ([ad5ac0a](https://github.com/ucsc/ucsc-custom-functionality/commit/ad5ac0a86eb4cf32eb11c3be36b8f691ad602266)), closes [#109](https://github.com/ucsc/ucsc-custom-functionality/issues/109)

### [26.10.7](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.5.0...v26.10.7) (2026-10-07)


### Bug Fixes

* harden ACF AJAX input and PHP 8 dereferences ([#103](https://github.com/ucsc/ucsc-custom-functionality/issues/103), [#104](https://github.com/ucsc/ucsc-custom-functionality/issues/104)) ([#134](https://github.com/ucsc/ucsc-custom-functionality/issues/134)) ([faa70f0](https://github.com/ucsc/ucsc-custom-functionality/commit/faa70f0a00869d52cbe90f3212c930d7bf740fd6))
* **news:** Add messages in UI for failure states. Save backup data for longer failures. ([afa8b15](https://github.com/ucsc/ucsc-custom-functionality/commit/afa8b157992c1903792b4ba0854dad0b10affc57))
* **news:** Cache rendered block data instead of API response, and only set transient when data is fetched. ([982f57d](https://github.com/ucsc/ucsc-custom-functionality/commit/982f57d08e6509c955ddd8eed0a9501423d0792c))
* **news:** reduce API requests by using `_embed` to fetch related data in a single call ([f54c41e](https://github.com/ucsc/ucsc-custom-functionality/commit/f54c41e891397f53985cc6b09b750c63b01df0e5))
* **news:** Reduce requested data to just fields we need to render the block ([e253d15](https://github.com/ucsc/ucsc-custom-functionality/commit/e253d150be44661c6edd6c5e6cb69cbf8331f34d))
* **news:** Reset terms field when a new taxonomy is selected ([61b0e22](https://github.com/ucsc/ucsc-custom-functionality/commit/61b0e22991bf38d2a99417e155ab5a5cf3039a05))

## [2.5.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.6...v2.5.0) (2026-09-16)


### Bug Fixes

* **block:** 🐛 Fix failure to load taxonomies and terms in News Block ([#136](https://github.com/ucsc/ucsc-custom-functionality/issues/136)) ([e7d7840](https://github.com/ucsc/ucsc-custom-functionality/commit/e7d78405864f0270d56454e73673262ab620b481)), closes [#135](https://github.com/ucsc/ucsc-custom-functionality/issues/135)
* escape all block view output ([#126](https://github.com/ucsc/ucsc-custom-functionality/issues/126)) ([9a9bacf](https://github.com/ucsc/ucsc-custom-functionality/commit/9a9bacf92d2e04b7e1b1e92a0ab4ed7905f19fda)), closes [#116](https://github.com/ucsc/ucsc-custom-functionality/issues/116) [#106](https://github.com/ucsc/ucsc-custom-functionality/issues/106) [#116](https://github.com/ucsc/ucsc-custom-functionality/issues/116)
* give each block's script a unique handle ([#102](https://github.com/ucsc/ucsc-custom-functionality/issues/102)) ([#130](https://github.com/ucsc/ucsc-custom-functionality/issues/130)) ([9f565a0](https://github.com/ucsc/ucsc-custom-functionality/commit/9f565a0bb5196233c4c97d21ff8752318e31ef50))
* register magazine block by correcting its view directory name ([#115](https://github.com/ucsc/ucsc-custom-functionality/issues/115)) ([e050cb5](https://github.com/ucsc/ucsc-custom-functionality/commit/e050cb5840b1aeb733ec85f676e4e438de2ec8be)), closes [#100](https://github.com/ucsc/ucsc-custom-functionality/issues/100)
* restore working phpcs and npm lint gates ([#117](https://github.com/ucsc/ucsc-custom-functionality/issues/117)) ([088a33c](https://github.com/ucsc/ucsc-custom-functionality/commit/088a33c8c376465ac88ae91eb003959c176d9f6f)), closes [#101](https://github.com/ucsc/ucsc-custom-functionality/issues/101)

## [2.0.6](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.4...v2.0.6) (2026-04-15)


### Bug Fixes

* **news:** 🚑️ Fix issue on news site where custom blocks failed to load their stylesheets ([dfd2295](https://github.com/ucsc/ucsc-custom-functionality/commit/dfd229589510e8e401201ef17b27beb027adf3ff))

## [2.0.5](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.4...v2.0.5) (2026-04-15)


### Bug Fixes

* **news:** 🚑️ Fix issue on news site where custom blocks failed to load their stylesheets ([dfd2295](https://github.com/ucsc/ucsc-custom-functionality/commit/dfd229589510e8e401201ef17b27beb027adf3ff))

## [2.0.4](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.3...v2.0.4) (2026-04-13)


### Bug Fixes

* 🔒️ Remove option to enable XML-RPC, since it is a security risk ([#95](https://github.com/ucsc/ucsc-custom-functionality/issues/95)) ([54ee38d](https://github.com/ucsc/ucsc-custom-functionality/commit/54ee38d6e4e910e69ddb7d903bc2b943f24e82db))

## [2.0.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.2...v2.0.3) (2026-04-10)


### Bug Fixes

* 🐛 Resolve babel runtime issue introduced by the update to `wp-scripts` ([267d5cd](https://github.com/ucsc/ucsc-custom-functionality/commit/267d5cd64be3e7800fa7bc97236bfc374730cecd))

## [2.0.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.1...v2.0.2) (2026-04-10)

## [2.0.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v2.0.0...v2.0.1) (2026-04-10)


### Bug Fixes

* Typo in release script ([fec311b](https://github.com/ucsc/ucsc-custom-functionality/commit/fec311b69af2183e7ecb17fe8737d45105d6cf0a))

## [2.0.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.10.1...v2.0.0) (2026-04-10)

## [1.10.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.10.0...v1.10.1) (2026-04-10)

## [1.10.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.8...v1.10.0) (2026-04-10)


### Features

* ✨ Add a toggle button in the admin dashboard for XMLRPC to enable external editing when needed ([#94](https://github.com/ucsc/ucsc-custom-functionality/issues/94)) ([a808f55](https://github.com/ucsc/ucsc-custom-functionality/commit/a808f5518075d25ffea9759663655a86b9332dc7)), closes [#91](https://github.com/ucsc/ucsc-custom-functionality/issues/91)

## [1.9.8](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.7...v1.9.8) (2026-04-09)


### Bug Fixes

* ensure image_meta is always an array in Featured_News_Block_Controller ([d33874f](https://github.com/ucsc/ucsc-custom-functionality/commit/d33874f02916c3887e84ed5a1359eb8cdb100aa6))

### [1.9.7](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.5...v1.9.7) (2026-03-24)


### Bug Fixes

* 🐛 Use block name instead of path in Assets_Enqueuer to prevent PHP 8.1 fatal error ([#93](https://github.com/ucsc/ucsc-custom-functionality/issues/93)) ([f6100e8](https://github.com/ucsc/ucsc-custom-functionality/commit/f6100e8a2abd85dca52e061c9a5f48b7f79dea80))
* 🚀 Revert release.yml file to previous ([832988e](https://github.com/ucsc/ucsc-custom-functionality/commit/832988e23a89ae14ce78765b2d76b0191cf2ec33))

### [1.9.6](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.5...v1.9.6) (2026-03-24)


### Bug Fixes

* 🐛 Use block name instead of path in Assets_Enqueuer to prevent PHP 8.1 fatal error ([#93](https://github.com/ucsc/ucsc-custom-functionality/issues/93)) ([f6100e8](https://github.com/ucsc/ucsc-custom-functionality/commit/f6100e8a2abd85dca52e061c9a5f48b7f79dea80))
* 🚀 Revert release.yml file to previous ([832988e](https://github.com/ucsc/ucsc-custom-functionality/commit/832988e23a89ae14ce78765b2d76b0191cf2ec33))

### [1.9.5](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.4...v1.9.5) (2025-05-23)


### Bug Fixes

* Actions: deploy fix ([3befb9e](https://github.com/ucsc/ucsc-custom-functionality/commit/3befb9e8daaa703375b9cb89df96e084a24fa455))
* Actions: deploy fix ssh ([eeb9696](https://github.com/ucsc/ucsc-custom-functionality/commit/eeb96966596c58c9d687bb01631ed1a22801ed4f))

### [1.9.4](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.3...v1.9.4) (2025-05-23)

### [1.9.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.2...v1.9.3) (2025-05-22)


### Bug Fixes

* 🛠️ Embeds on other sites get proper embed template ([#86](https://github.com/ucsc/ucsc-custom-functionality/issues/86)) ([1bafaab](https://github.com/ucsc/ucsc-custom-functionality/commit/1bafaab96a699c688ae83164a5bc03d63f40c89a)), closes [#83](https://github.com/ucsc/ucsc-custom-functionality/issues/83)

### [1.9.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.1...v1.9.2) (2025-05-21)


### Bug Fixes

* 🛠 Missing padding in post header when no featured image ([#77](https://github.com/ucsc/ucsc-custom-functionality/issues/77)) ([0d0c078](https://github.com/ucsc/ucsc-custom-functionality/commit/0d0c078bf893d2b1831fc785c74d9b308dadc95d)), closes [#76](https://github.com/ucsc/ucsc-custom-functionality/issues/76)

### [1.9.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.9.0...v1.9.1) (2025-05-13)

## [1.9.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.8.4...v1.9.0) (2025-05-12)


### Features

* ✨ Add block variation for aligned images ([#81](https://github.com/ucsc/ucsc-custom-functionality/issues/81)) ([0ba47a2](https://github.com/ucsc/ucsc-custom-functionality/commit/0ba47a2cc43e72ec73f10e1ee9195a03d158265c)), closes [#80](https://github.com/ucsc/ucsc-custom-functionality/issues/80)

### [1.8.4](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.8.3...v1.8.4) (2025-04-22)


### Bug Fixes

* 🚑 Set environment type accurately so news block fetches data from the correct source ([#75](https://github.com/ucsc/ucsc-custom-functionality/issues/75)) ([edf1a96](https://github.com/ucsc/ucsc-custom-functionality/commit/edf1a96ab87d8c1f275b87d1d1c68d8508d4f64e)), closes [#74](https://github.com/ucsc/ucsc-custom-functionality/issues/74)

### [1.8.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.8.2...v1.8.3) (2025-04-17)

### [1.8.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.8.1...v1.8.2) (2025-04-17)


### Features

* 🎉 Add ability to choose 3, 6, or 9 posts to be displayed in the News Block ([#71](https://github.com/ucsc/ucsc-custom-functionality/issues/71)) ([b0472b9](https://github.com/ucsc/ucsc-custom-functionality/commit/b0472b9742cf496566805ce398193650c0ee490b)), closes [#66](https://github.com/ucsc/ucsc-custom-functionality/issues/66)


### Bug Fixes

* 🚑 Fix taxonomies available in the News Block settings. Fixes [#64](https://github.com/ucsc/ucsc-custom-functionality/issues/64) ([60449e1](https://github.com/ucsc/ucsc-custom-functionality/commit/60449e13e678602d58c9b2b86db3fbcde033f41d))
* 🚑 Fix taxonomies available in the News Block settings. Fixes [#64](https://github.com/ucsc/ucsc-custom-functionality/issues/64) ([1734807](https://github.com/ucsc/ucsc-custom-functionality/commit/17348070d49bd05381090be82c422a7a4d17ef85))
* 🛠 Sets styled 'related terms' to appear on single posts only. Resolves [#67](https://github.com/ucsc/ucsc-custom-functionality/issues/67) ([#73](https://github.com/ucsc/ucsc-custom-functionality/issues/73)) ([dd1dfe5](https://github.com/ucsc/ucsc-custom-functionality/commit/dd1dfe525b4d4d312e82dbe3d6524574dab7c02c))

### [1.8.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.8.0...v1.8.1) (2025-04-03)


### Bug Fixes

* 🚑️ Update allowed taxonomies on News Block selector to include tags ([f1eb1bd](https://github.com/ucsc/ucsc-custom-functionality/commit/f1eb1bdae2a0a6ae2aa2619311259ffe981c2f03)), closes [#63](https://github.com/ucsc/ucsc-custom-functionality/issues/63)
* 🚑️ Update allowed taxonomies on News Block selector to include tags ([bc4ff82](https://github.com/ucsc/ucsc-custom-functionality/commit/bc4ff82b34939bc4aea7a7bf9c58ab7569960aaa))

## [1.8.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.5...v1.8.0) (2025-04-03)

### [1.7.5](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.4...v1.7.5) (2025-03-18)

### [1.7.4](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.3...v1.7.4) (2025-02-07)


### Bug Fixes

* 🚑️ Add assets folder to built plugin ([da1d761](https://github.com/ucsc/ucsc-custom-functionality/commit/da1d7611c2fef8c5af909bdc97e0bda6b24b49b6))

### [1.7.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.2...v1.7.3) (2025-02-06)


### Bug Fixes

* 🚑️ Update node modules 🤞 ([92e9baf](https://github.com/ucsc/ucsc-custom-functionality/commit/92e9baff080ddcbd4be715f0292f97603caea33b))
* 🚑️ Update node version in the Github release action ([c33766f](https://github.com/ucsc/ucsc-custom-functionality/commit/c33766f3105f32d0248d7e57181e1025532704ae))

### [1.7.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.1...v1.7.2) (2025-02-06)


### Bug Fixes

* 🚑️ Add webpack config to builds ([714e7f8](https://github.com/ucsc/ucsc-custom-functionality/commit/714e7f82f34be68d57038027735744b4c9c00c27))

### [1.7.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.7.0...v1.7.1) (2025-02-06)


### Bug Fixes

* 🚑️ Add `src` directory to the build manifest ([4acfec8](https://github.com/ucsc/ucsc-custom-functionality/commit/4acfec866c867235bcafdd0e9d5fddefa3a80e24))

## [1.7.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.6.0...v1.7.0) (2025-02-06)

## [1.6.1]

### Features
* Add new News Block 

## [1.6.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.5.3...v1.6.0) (2024-06-10)


### Features

* ensure the plugin properly checks for functions before calling them ([ba4f8b4](https://github.com/ucsc/ucsc-custom-functionality/commit/ba4f8b4470feb4e4b87efded7392e91cd7de7c06)), closes [#21](https://github.com/ucsc/ucsc-custom-functionality/issues/21)

### [1.5.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.5.2...v1.5.3) (2024-01-10)

### [1.5.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.5.1...v1.5.2) (2024-01-10)


### Bug Fixes

* 🐛 Numeric node version it is :-( ([a250457](https://github.com/ucsc/ucsc-custom-functionality/commit/a2504573b19f0675bc5a1559a1cc3de9f5fbd11f))

### [1.5.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.5.0...v1.5.1) (2024-01-09)


### Bug Fixes

* 🐛 Fix for Node version so we always use lts ([898d934](https://github.com/ucsc/ucsc-custom-functionality/commit/898d93428bd80c5e91e93b3b761f4d6d87865c39))
* 🐛 Setup action node version to numeric value ([5b6a9fe](https://github.com/ucsc/ucsc-custom-functionality/commit/5b6a9fe26181cd4fc300afa227db56fced4b6b76))
* 🐛 Wrap release node version in quotes ([899f836](https://github.com/ucsc/ucsc-custom-functionality/commit/899f836d0822297ce00482cd17bb03cc5314be6e))

## [1.5.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.4.0...v1.5.0) (2024-01-09)


### Features

* ✨ Add Github deployment workflow ([#20](https://github.com/ucsc/ucsc-custom-functionality/issues/20)) ([444eea2](https://github.com/ucsc/ucsc-custom-functionality/commit/444eea26689a0c4f045749f90ea16860660bb2a7))


### Bug Fixes

* 🐛 Remove xmlrpc link from wp_head since we've disabled the functionality in WordPress ([#18](https://github.com/ucsc/ucsc-custom-functionality/issues/18)) ([56e2a7f](https://github.com/ucsc/ucsc-custom-functionality/commit/56e2a7fe9189863d60815fa96197075043ab4651))

## [1.4.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.3.0...v1.4.0) (2023-10-10)


### Features

* ✨ Add shortcode `site-search` to display Google search results ([#14](https://github.com/ucsc/ucsc-custom-functionality/issues/14)) ([6eac524](https://github.com/ucsc/ucsc-custom-functionality/commit/6eac5248b9fa6bf040cc7d90fdb00bfe007f7d06))

## [1.3.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.2.2...v1.3.0) (2022-12-09)


### Features

* ⚡️ Update date format in last-modified shortcode ([05c9b9a](https://github.com/ucsc/ucsc-custom-functionality/commit/05c9b9a3bdea34fcaef9bfdde446c71608c09ac8))

### [1.2.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.2.1...v1.2.2) (2022-10-19)

### [1.2.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.2.0...v1.2.1) (2022-08-17)


### Bug Fixes

* :lock: Function to prevent Site Manager from elevating a user to Administrator. Fixes [#7](https://github.com/ucsc/ucsc-custom-functionality/issues/7) ([52b631c](https://github.com/ucsc/ucsc-custom-functionality/commit/52b631c3e8815cd5a6437d3cfd38d4de785efdc4))

## [1.2.0](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.1.4...v1.2.0) (2022-08-08)


### Features

* :sparkles: Add GA, SiteImprove, Security Headers and other scripts to functionality. ([024accc](https://github.com/ucsc/ucsc-custom-functionality/commit/024accc55a722a2a95dfa243b29d932c86842352))


### Bug Fixes

* 🐛 Remove Content-Security-Policy header ([70aa81a](https://github.com/ucsc/ucsc-custom-functionality/commit/70aa81aa0d3866d56df3abbb8e6fb29005cedc75))
* 📝 Remove additional security headers ([#9](https://github.com/ucsc/ucsc-custom-functionality/issues/9)) ([c8538fa](https://github.com/ucsc/ucsc-custom-functionality/commit/c8538fadac3d90c96ab5785c98826d0f2b075e9e))
* Bump plugin version to match last release ([924212b](https://github.com/ucsc/ucsc-custom-functionality/commit/924212b4e64497530741231ebb9b38838e2e3b0c))

### [1.1.4](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.1.3...v1.1.4) (2022-05-03)

### [1.1.3](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.1.2...v1.1.3) (2022-04-20)

### [1.1.2](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.1.1...v1.1.2) (2022-04-20)

### [1.1.1](https://github.com/ucsc/ucsc-custom-functionality/compare/v1.1.0...v1.1.1) (2022-04-20)

## 1.1.0 (2022-04-20)


### Features

* :sparkles: Add and enque `shortcodes.php`, moved shortcodes from themes `functions.php` per WP Theme Check ([d45ce61](https://github.com/ucsc/ucsc-custom-functionality/commit/d45ce613310ef6ce80cc4b914d0b76b44f233cf5))
* :sparkles: Add PHP/WP coding standards check, add `standard-version` via npm ([e93d80d](https://github.com/ucsc/ucsc-custom-functionality/commit/e93d80da52660203bb2239d4276aa97350886703))
* :tada: Scaffold out new `ucsc-main-core-functionality-plugin` and create a basic `role` function for a Site Admin ([5c39d5b](https://github.com/ucsc/ucsc-custom-functionality/commit/5c39d5b66a4f99ab87c4181e13557105585b5229))
* ✨ Remove ucsc_site_manager role on plugin deactivation. Resolves [#1](https://github.com/ucsc/ucsc-custom-functionality/issues/1) ([4fe0cae](https://github.com/ucsc/ucsc-custom-functionality/commit/4fe0caef6c3e1551ed1c32cc8e042f4db6ae26f0))
* 🚀 Add build/zip script and file manifest ([d82f8da](https://github.com/ucsc/ucsc-custom-functionality/commit/d82f8da4c4ae2a659edff292233338d395a3b8fd))


### Bug Fixes

* :art: replace theme function prefix with plugin function prefix. ([303dabb](https://github.com/ucsc/ucsc-custom-functionality/commit/303dabb8abaa01585bedf8e3007418e647d5d5ab))
* 🐛 Remove breadcrumb library since we don't use it in this plugin ([87c7cc5](https://github.com/ucsc/ucsc-custom-functionality/commit/87c7cc5c06de5a0fdf1b7e06832d40813da6e2eb))
* 🐛 Update slug and label; Set proper capabilities. Resolves [#2](https://github.com/ucsc/ucsc-custom-functionality/issues/2) ([27a0444](https://github.com/ucsc/ucsc-custom-functionality/commit/27a0444dc7baff899d6c31a493dcf79086548e92))
