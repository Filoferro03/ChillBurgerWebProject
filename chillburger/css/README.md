<a id="top"></a>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/banners/styles.svg" width="100%" alt="ChillBurger, Styles: Colours, fonts and reusable classes"></a>
</p>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../README.md"><img src="../../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="../api/README.md"><img src="../../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="../db/README.md"><img src="../../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="../js/README.md"><img src="../../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="../template/README.md"><img src="../../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="#top"><img src="../../docs/assets/nav/styles-on.svg" height="30" alt="Styles (this page)"></a>
  <a href="../../docker/README.md"><img src="../../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../../mockup/README.md"><img src="../../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

The site uses [Bootstrap 5.3](https://getbootstrap.com/docs/5.3/) for the grid and the components, and these stylesheets for its own look: warm browns, handwritten titles, small animations.

**On this page:** [Palette](#palette) · [Fonts](#fonts) · [Phone and desktop](#breakpoints) · [Files](#files) · [Classes to reuse](#classes)

## <a id="palette" href="#palette"><img src="../../docs/assets/icons/styles.svg" width="28" align="top" alt="#"></a> Palette

<p align="center">
  <img src="../../docs/assets/palette.svg" width="100%" alt="The five browns of the site: #7F5539, #9C6644, #B08968, #DDB892, #E6CCB2">
</p>

| Colour | Where you see it |
|:--|:--|
| `#7F5539` | Text on the cards, buttons, current page number |
| `#9C6644` | Header, footer, titles |
| `#B08968` | Side menu on phones, page numbers under the mouse |
| `#DDB892` | Background of the pages, name of the site, underlines in the menu |
| `#E6CCB2` | Cards and dialogs |

The colours are written directly in the rules, so to change one, search for its code in this folder. Most of them are in [style.css](style.css).

## <a id="fonts" href="#fonts"><img src="../../docs/assets/icons/mockups.svg" width="28" align="top" alt="#"></a> Fonts

| Font | Used for | Where it comes from |
|:--|:--|:--|
| [Leckerli One](https://fonts.google.com/specimen/Leckerli+One) | Header and titles | [fonts/](../fonts), loaded by `style.css` with the name `cute` |
| [Nunito](https://fonts.google.com/specimen/Nunito) | Everything else | Google Fonts, loaded by [base.php](../template/base.php) |
| [Font Awesome 6.4](https://fontawesome.com/) | Icons | cdnjs, loaded by `base.php` |

## <a id="breakpoints" href="#breakpoints"><img src="../../docs/assets/icons/phone.svg" width="28" align="top" alt="#"></a> Phone and desktop

<table>
  <tr>
    <td width="75%" valign="top"><img src="../../docs/screenshots/order.webp" alt="Order page on a wide screen, four products in a row"></td>
    <td width="25%" valign="top"><img src="../../docs/screenshots/mobile-order.webp" alt="Order page on a phone, two products in a row"></td>
  </tr>
</table>

| Width | What changes |
|:--|:--|
| up to 768px | The `.mobile` header takes the place of the `.desktop` one: menu button, name of the site, icons |
| up to 576px | The photos of *About us* are shorter |
| any | The Bootstrap grid goes from two products in a row on phones to four on wide screens |

## <a id="files" href="#files"><img src="../../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Files

`style.css` is on every page. The others are added by the pages that need them, with [`$templateParams["css"]`](../template/README.md#parameters).

| File | What it styles | Pages |
|:--|:--|:--|
| [style.css](style.css) | Colours, fonts, header, titles, cards, pagination, buttons, dialogs | all |
| [menu_style.css](menu_style.css) | Category filters, height of the photos | menu, order, manager's menu |
| [order_now_style.css](order_now_style.css) | Green **+** button and the “+1” that flies away | order, menu |
| [reviews.css](reviews.css) | Stars and list of the reviews | reviews |
| [about_us_style.css](about_us_style.css) | Timeline and photo carousel | about us |
| [manager_style.css](manager_style.css) | Links of the dashboard | dashboard, manager's notifications |
| [manager_menu_style.css](manager_menu_style.css) | Forms, dialogs and messages | manager's menu, stock |
| [manager_stock_style.css](manager_stock_style.css) | Status filter and ingredient photos | stock |

## <a id="classes" href="#classes"><img src="../../docs/assets/icons/features.svg" width="28" align="top" alt="#"></a> Classes to reuse

| Class | Effect |
|:--|:--|
| `custom-title` | Handwritten title. Put the text in `.txt`, which has a white shadow, and the emoji in `.emoji`, which doesn't |
| `animate-underline` | A line that draws itself under the title when the page opens |
| `a-underline`, `header-menu` | A line that appears under the mouse |
| `hover-up` | A card that rises under the mouse |
| `btn-body`, `order-button` | The two brown buttons |
| `btn-filter` | Filter button; add `active` to the selected one |
| `notification-badge` | The red dot; add `active` to show it |

```html
<h2 class="display-4 custom-title text-center">
  <span class="txt">Ordina Ora</span>
  <span class="emoji">🤩</span>
</h2>

<div class="card hover-up">…</div>
```

---

<p align="center">
  <a href="../template/README.md">← Templates</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../../docker/README.md">Docker →</a>
</p>
