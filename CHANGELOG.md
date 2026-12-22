# Changelog

## [0.1.0-beta.7](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.6...v0.1.0-beta.7) (2026-12-22)


### Bug Fixes

* sync the spec, platform sellers' payouts are no longer held ([#44](https://github.com/KetaPay/ketapay-php/issues/44)) ([e7b478c](https://github.com/KetaPay/ketapay-php/commit/e7b478c76d76d609a84305c93cc6182aa839802d))

## [0.1.0-beta.6](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.5...v0.1.0-beta.6) (2026-11-30)


### Features

* **disputes:** add disputes-&gt;resolve for platform rulings (ENG-577) ([#39](https://github.com/KetaPay/ketapay-php/issues/39)) ([4e6fcc2](https://github.com/KetaPay/ketapay-php/commit/4e6fcc28e67c71a01f0b4e2a4ea7cfef9fff0bd6))
* **verification-links:** create a seller verification link with return URLs ([#38](https://github.com/KetaPay/ketapay-php/issues/38)) ([fdb57a3](https://github.com/KetaPay/ketapay-php/commit/fdb57a33aaa77d3faabfed73bc666ace0423fe17))

## [0.1.0-beta.5](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.4...v0.1.0-beta.5) (2026-11-06)


### ⚠ BREAKING CHANGES

* add pricing->retrieve and the new fee fields (ENG-614) ([#31](https://github.com/KetaPay/ketapay-php/issues/31))
* drop testHelpers->escrows->simulate, add milestones->requestChanges ([#28](https://github.com/KetaPay/ketapay-php/issues/28))

### Features

* add pricing-&gt;retrieve and the new fee fields (ENG-614) ([#31](https://github.com/KetaPay/ketapay-php/issues/31)) ([89df2bf](https://github.com/KetaPay/ketapay-php/commit/89df2bf179449c7d93eb7f80853dda366392bf0b))
* drop testHelpers-&gt;escrows-&gt;simulate, add milestones-&gt;requestChanges ([#28](https://github.com/KetaPay/ketapay-php/issues/28)) ([9595cc3](https://github.com/KetaPay/ketapay-php/commit/9595cc3740adf2ff04a12d9f5014be3af2e19336))

## [0.1.0-beta.4](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.3...v0.1.0-beta.4) (2026-10-31)


### ⚠ BREAKING CHANGES

* drop category from checkout sessions and escrows ([#25](https://github.com/KetaPay/ketapay-php/issues/25))
* **escrows:** remove escrows->cancel, following the spec ([#22](https://github.com/KetaPay/ketapay-php/issues/22))

### Features

* **disputes:** follow the spec and serve disputes in e2e ([#21](https://github.com/KetaPay/ketapay-php/issues/21)) ([3fc9afb](https://github.com/KetaPay/ketapay-php/commit/3fc9afbdbb5825f4743943137d848be4bb62aaea))
* drop category from checkout sessions and escrows ([#25](https://github.com/KetaPay/ketapay-php/issues/25)) ([c297f95](https://github.com/KetaPay/ketapay-php/commit/c297f95a2392c31179fae23f52179b319d10e78b))
* **escrows:** remove escrows-&gt;cancel, following the spec ([#22](https://github.com/KetaPay/ketapay-php/issues/22)) ([5cf42de](https://github.com/KetaPay/ketapay-php/commit/5cf42de7abfaeb0a15eca31f17182f93e5fe4964))
* **files:** follow the spec's file changes and serve files in e2e ([#20](https://github.com/KetaPay/ketapay-php/issues/20)) ([673cccf](https://github.com/KetaPay/ketapay-php/commit/673cccfd59e0e77b5d8189ab1e2a7c0cfb62a947))
* refund an escrow, read a money action, escalate a dispute ([#26](https://github.com/KetaPay/ketapay-php/issues/26)) ([a682784](https://github.com/KetaPay/ketapay-php/commit/a682784010daa1bbd5a61e6e11afac2ceec0b992))

## [0.1.0-beta.3](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.2...v0.1.0-beta.3) (2026-10-25)


### Bug Fixes

* skip E2E scenarios the API doesn't serve yet, like the Node SDK ([#18](https://github.com/KetaPay/ketapay-php/issues/18)) ([7efc029](https://github.com/KetaPay/ketapay-php/commit/7efc029ecec831433c5ffdd97c9a3dba0749c3ec))

## [0.1.0-beta.2](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.1...v0.1.0-beta.2) (2026-10-22)


### Features

* checkout sessions without a seller, for a business selling its own goods ([#16](https://github.com/KetaPay/ketapay-php/issues/16)) ([2b480a4](https://github.com/KetaPay/ketapay-php/commit/2b480a44c1c9dd9cb780f2bfbfa7d52f3d001e4e))
* webhook endpoints default to every event ([#12](https://github.com/KetaPay/ketapay-php/issues/12)) ([8568686](https://github.com/KetaPay/ketapay-php/commit/85686866b41fdea90b3ac8a2340d2aa018ed38b3))


### Bug Fixes

* accept options after the key in the KetaPay constructor ([#14](https://github.com/KetaPay/ketapay-php/issues/14)) ([a4aa5c7](https://github.com/KetaPay/ketapay-php/commit/a4aa5c71e3b513585e56bb57aeffcbf3c0380afe))

## [0.1.0-beta.1](https://github.com/KetaPay/ketapay-php/compare/v0.1.0-beta.1...v0.1.0-beta.1) (2026-10-11)


### Features

* appInfo option, appended to the User-Agent ([#7](https://github.com/KetaPay/ketapay-php/issues/7)) ([99a5044](https://github.com/KetaPay/ketapay-php/commit/99a504456bdf1ce2c95808fa0ab60641df17eadf))
* KetaPay PHP SDK ([d33f8a1](https://github.com/KetaPay/ketapay-php/commit/d33f8a115722d789c9d8ab81611b2301d641f71e))
* KetaPay PHP SDK ([414a77d](https://github.com/KetaPay/ketapay-php/commit/414a77d42122ac638167447da9b2fd36eea6dcbb))
* typed request parameters ([#6](https://github.com/KetaPay/ketapay-php/issues/6)) ([87b74da](https://github.com/KetaPay/ketapay-php/commit/87b74da387aa430ab67e41bcba78bce7ee314493))

## Changelog

Release notes are written by Release Please from conventional commits.
