<a id="top"></a>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/banners/templates.svg" width="100%" alt="ChillBurger, Templates: One layout, many views"></a>
</p>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../README.md"><img src="../../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="../api/README.md"><img src="../../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="../db/README.md"><img src="../../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="../js/README.md"><img src="../../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="#top"><img src="../../docs/assets/nav/templates-on.svg" height="30" alt="Templates (this page)"></a>
  <a href="../css/README.md"><img src="../../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="../../docker/README.md"><img src="../../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../../mockup/README.md"><img src="../../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

The templates are the HTML of the site. [base.php](base.php) is the frame around every page; the other files are the content that goes inside it.

**On this page:** [The layout](#layout) · [What a page tells the layout](#parameters) · [Add a page](#add-a-page) · [All the templates](#templates)

## <a id="layout" href="#layout"><img src="../../docs/assets/icons/templates.svg" width="28" align="top" alt="#"></a> The layout

From top to bottom, every page is made of:

| Part | What is in it |
|:--|:--|
| `<head>` | Title, fonts, Bootstrap, icons |
| `<header>` | The navigation bar: one for phones, one for wide screens |
| **`<main>`** | **The template of the page** |
| `<footer>` | Social links |
| Scripts | The shared ones, then those of the page |

The header has two versions, `.mobile` and `.desktop`, and the [stylesheet](../css/README.md#breakpoints) shows one of them. Both change their icons with the [role](../README.md#roles) of the user.

<table>
  <tr>
    <td width="75%" valign="top"><img src="../../docs/screenshots/menu.webp" alt="Menu with the header for wide screens"></td>
    <td width="25%" valign="top"><img src="../../docs/screenshots/mobile-menu.webp" alt="Menu with the header for phones"></td>
  </tr>
</table>

## <a id="parameters" href="#parameters"><img src="../../docs/assets/icons/settings.svg" width="28" align="top" alt="#"></a> What a page tells the layout

Each page fills the `$templateParams` array before loading `base.php`:

| Key | What it is | Example |
|:--|:--|:--|
| `titolo` | Title of the browser tab | `"Carrello"` |
| `nome` | Template to put in `<main>` | `"template/cart-view.php"` |
| `js` | Scripts of the page, optional | `array("js/cart.js")` |
| `css` | Extra stylesheets, optional | `array("css/menu_style.css")` |

> [!IMPORTANT]
> Always write the `template/` prefix in `nome`. `order-details.php` exists both here and in the main folder: without the prefix, PHP loads the wrong one.

## <a id="add-a-page" href="#add-a-page"><img src="../../docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Add a page

A complete example, a page with the three cheapest products:

**1.** The template, `template/cheap-eats.php`:

```php
<section class="container py-5">
    <h2 class="display-4 custom-title text-center mb-3">
        <span class="txt">Cheap eats</span>
        <span class="emoji">🍟</span>
    </h2>
    <div id="cheapList" class="text-center fs-4"></div>
</section>
```

**2.** The script, `js/cheap-eats.js`:

```js
async function loadCheapEats() {
  const response = await fetch("api/api-menu.php");
  const { products } = await response.json();
  const cheapest = products.sort((a, b) => a.prezzo - b.prezzo).slice(0, 3);

  document.querySelector("#cheapList").innerHTML = cheapest
    .map((p) => `<p>${p.nome}: ${p.prezzo}€</p>`)
    .join("");
}

loadCheapEats();
```

**3.** The page, `cheap-eats.php`, in the [main folder](..):

```php
<?php
require_once("bootstrap.php");

$templateParams["titolo"] = "ChillBurger - Cheap eats";
$templateParams["nome"] = "template/cheap-eats.php";
$templateParams["js"] = array("js/cheap-eats.js");

require("template/base.php");
```

**4.** Open <http://localhost:8080/cheap-eats.php>. With Docker, run `docker compose up -d --build` first, to copy the new files into the container.

## <a id="templates" href="#templates"><img src="../../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> All the templates

Most of them are empty containers that a [script](../js/README.md) fills with data. The third column says where.

| Template | Page | Filled by the script |
|:--|:--|:--|
| [homepage.php](homepage.php) | [index.php](../index.php) | |
| [menu-main.php](menu-main.php) | [menu.php](../menu.php) | `#menuDiv` |
| [burger-details-view.php](burger-details-view.php) | [burger-details.php](../burger-details.php) | `#burger-details` |
| [reviews-list.php](reviews-list.php) | [reviews.php](../reviews.php) | `#reviewsList`, `#reviewsPagination` |
| [public-order-items-main.php](public-order-items-main.php) | [public-order-items.php](../public-order-items.php) | `#orderItemsContainer` |
| [about_us_main.php](about_us_main.php) | [about_us.php](../about_us.php) | |
| [login-form.php](login-form.php) | [login.php](../login.php) | the messages under the forms |
| [access_denied.php](access_denied.php) | [order_now.php](../order_now.php), for a manager | |

<details>
<summary><b>Customer templates</b></summary>
<br>

| Template | Page | Filled by the script |
|:--|:--|:--|
| [order_now_main.php](order_now_main.php) | [order_now.php](../order_now.php) | `#menuGrid` and the filters above it |
| [cart-view.php](cart-view.php) | [cart.php](../cart.php) | `#cart-elements`, `#summary-details`, `#availability-alert` |
| [edit-burger-view.php](edit-burger-view.php) | [edit-burger.php](../edit-burger.php) | `#ingredients-container` |
| [payment.php](payment.php) | [checkout.php](../checkout.php) | `#orderDetailsContainer`, `#delivery-date`, `#delivery-time` |
| [profile-orders.php](profile-orders.php) | [profile.php](../profile.php) | `#orders-list`, `#orders-pagination` and the user's data |
| [order-details.php](order-details.php) | [order-view.php](../order-view.php) | `#orderDetailsContainer`, `#reviewContainer` |
| [notifications.php](notifications.php) | [notifications.php](../notifications.php) | `#notes-container` |

</details>

<details>
<summary><b>Manager templates</b></summary>
<br>

| Template | Page | Filled by the script |
|:--|:--|:--|
| [manager_main.php](manager_main.php) | [manager.php](../manager.php) | the manager's data |
| [manager_orders_main.php](manager_orders_main.php) | [manager_orders.php](../manager_orders.php) | `#ordersGrid`, `#historyGrid` and their pages |
| [manager_order_details_main.php](manager_order_details_main.php) | [order-details.php](../order-details.php) | `#orderDetailsContainer` |
| [manager_menu_main.php](manager_menu_main.php) | [manager_menu.php](../manager_menu.php) | `#filter-group`, `#product-list`, `#modal-box` |
| [manager-edit-burger-main.php](manager-edit-burger-main.php) | [manager_edit_burger.php](../manager_edit_burger.php) | the form and the rows of the recipe |
| [manager_stock_main.php](manager_stock_main.php) | [manager_stock.php](../manager_stock.php) | `#stock-table`, `#pager` and the counters |
| [manager_new_ingredient_main.php](manager_new_ingredient_main.php) | [manager_new_ingredient.php](../manager_new_ingredient.php) | the photo preview |
| [manager_notifications_main.php](manager_notifications_main.php) | [manager_notifications.php](../manager_notifications.php) | `#manager-notifications` |

</details>

---

<p align="center">
  <a href="../js/README.md">← JavaScript</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../css/README.md">Styles →</a>
</p>
