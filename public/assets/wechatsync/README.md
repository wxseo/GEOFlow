# Wechatsync article sync SDK

Third-party material redistributed unmodified for the admin multi-platform sync
integration (see `docs/licenses/wechatsync-GPL-3.0.txt` and the `NOTICE` file).

| Item | Value |
| --- | --- |
| Project | [wechatsync/Wechatsync](https://github.com/wechatsync/Wechatsync) (文章同步助手) |
| Component | Webpack build of the extension UI bundle, providing `window.syncPost` / `window.$syncer` |
| License | GNU General Public License, Version 3 (GPL-3.0) |
| Modifications | None. The bundle is redistributed byte-for-byte as published. |

## Files

| File | Purpose |
| --- | --- |
| `main.js` | Extension UI bundle exposing `window.syncPost`, `window.setupPost` and `window.$syncer` |
| `styles.css` | Stylesheet for the sync dialog |
| `313f7dacf2076822059d.woff`, `4520188144a17fb24a6a.ttf` | Icon fonts referenced by the stylesheet |

## Notes

- The bundle header references `main.js.LICENSE.txt`, the webpack-extracted
  license file of the upstream build. That file is not published in the
  upstream repository, so it is not redistributed here. The upstream project
  license is retained at `docs/licenses/wechatsync-GPL-3.0.txt`.
- The assets are loaded on demand by
  `resources/views/admin/articles/partials/wechatsync-bridge.blade.php`; they
  are not part of the Vite build output.
