<a id="top"></a>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/banners/javascript.svg" width="100%" alt="ChillBurger, JavaScript: What runs in the browser, page by page"></a>
</p>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../README.md"><img src="../../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="../api/README.md"><img src="../../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="../db/README.md"><img src="../../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="#top"><img src="../../docs/assets/nav/javascript-on.svg" height="30" alt="JavaScript (this page)"></a>
  <a href="../template/README.md"><img src="../../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="../css/README.md"><img src="../../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="../../docker/README.md"><img src="../../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../../mockup/README.md"><img src="../../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

Plain JavaScript, with no framework and nothing to build. Each page loads its own script, which asks the [API](../api/README.md) for the data and writes it into the [template](../template/README.md).

**On this page:** [How a script works](#pattern) · [Scripts by page](#scripts) · [Shared scripts](#shared) · [Customizing a burger](#customization) · [Checkout](#checkout)

## <a id="pattern" href="#pattern"><img src="../../docs/assets/icons/flow.svg" width="28" align="top" alt="#"></a> How a script works

They all follow the same steps. This is the idea behind [menu.js](menu.js), in short:

```js
// 1. Ask the API
async function fetchData(url, formData) {
  const response = await fetch(url, { method: "POST", body: formData });
  return await response.json();
}

// 2. Turn the data into HTML
function generateProducts(products) {
  return products.map((p) => `<p>${p.nome}: ${p.prezzo}€</p>`).join("");
}

// 3. Put it in the page
async function getProductsData() {
  const json = await fetchData("api/api-menu.php", new FormData());
  document.querySelector("#menuDiv").innerHTML = generateProducts(json.products);
}

getProductsData();
```

## <a id="scripts" href="#scripts"><img src="../../docs/assets/icons/javascript.svg" width="28" align="top" alt="#"></a> Scripts by page

| Script | Page | What it does |
|:--|:--|:--|
| [menu.js](menu.js) | Menu | Products grouped by category |
| [burger-details.js](burger-details.js) | Burger details | Photo and ingredients |
| [reviews.js](reviews.js) | Reviews | Reviews with stars and pages |
| [public-order-items.js](public-order-items.js) | Order of a review | Products, without prices or personal data |
| [login.js](login.js) | Login | Login, registration, password checks |
| [order_now.js](order_now.js) | Order | Category filters, **+** button |
| [cart.js](cart.js) | Cart | Quantities, removal, availability check |
| [edit-burger.js](edit-burger.js) | Customization | Quantity of each ingredient |
| [checkout.js](checkout.js) | Checkout | Delivery times, form checks, payment |
| [profile.js](profile.js) | Profile | Data, order history, delivery confirmation |
| [order-view.js](order-view.js) | Order of a customer | Details and review |
| [notifications.js](notifications.js) | Notifications | List, mark as read, go to the order |

<details>
<summary><b>Manager pages</b></summary>
<br>

| Script | Page | What it does |
|:--|:--|:--|
| [manager.js](manager.js) | Dashboard | Data of the manager, logout |
| [manager-orders.js](manager-orders.js) | Orders | Active orders, history, next state |
| [manager-orders-view.js](manager-orders-view.js) | Order details | Content of an order |
| [manager_menu.js](manager_menu.js) | Menu | Filters, edit and delete dialogs |
| [manager-edit-burger.js](manager-edit-burger.js) | Product form | Photo preview, rows of the recipe |
| [manager_stock.js](manager_stock.js) | Stock | Search, status filter, quantities |
| [manager_new_ingredient.js](manager_new_ingredient.js) | New ingredient | Form with photo |
| [manager_notifications.js](manager_notifications.js) | Notifications | List, mark as read |

</details>

## <a id="shared" href="#shared"><img src="../../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Shared scripts

[base.php](../template/base.php) loads these three on every page, before the page's own script:

| File | What it offers |
|:--|:--|
| [components.js](shared/components.js) | `createPaginationComponent(currentPage, totalPages, onPageClick, visiblePages = 5)` |
| [utils.js](shared/utils.js) | `formatDateFromTimestamp()`, `formatTimeFromTimestamp()`, `generateStarRating()` |
| [animation-dot.js](shared/animation-dot.js) | `checkNewNotifications()`: shows the red dot on the bell when there is something to read |

The pagination returns a ready `<nav>`, or `null` when there is only one page. The reviews use it like this:

```js
const pagination = createPaginationComponent(data.currentPage, data.totalPages, loadReviews);
if (pagination) {
  paginationContainer.appendChild(pagination);
}
```

## <a id="customization" href="#customization"><img src="../../docs/assets/icons/styles.svg" width="28" align="top" alt="#"></a> Customizing a burger

<table>
  <tr>
    <td width="75%" valign="top"><img src="../../docs/screenshots/customize.webp" alt="Ingredients of a burger with minus and plus buttons"></td>
    <td width="25%" valign="top"><img src="../../docs/screenshots/mobile-customize.webp" alt="The same page on a phone"></td>
  </tr>
</table>

1. **+** on the order page puts a burger in the cart, with its own `idpersonalizzazione`.
2. In the cart, *Modifica* opens `edit-burger.php?id=…` with that id.
3. Each ingredient goes from **0** (taken out) to **2** (extra portion). The essential ones are locked.
4. Nothing is sent until *Salva*. Then [edit-burger.js](edit-burger.js) makes one `modify` call for each change, and one `deleteIngredient` call for each change that was undone.
5. The [database](../db/README.md#prices) computes the new price, and the page goes back to the cart.

## <a id="checkout" href="#checkout"><img src="../../docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Checkout

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
sequenceDiagram
    participant C as Customer
    participant J as checkout.js
    participant O as api-orders.php
    participant K as api-cart.php
    C->>J: chooses a day
    J->>O: getAvailableTimes
    O-->>J: free times
    C->>J: fills in the form and pays
    J->>J: checks the fields
    J->>O: payed
    O-->>J: success
    J->>K: createNewCart
    K-->>J: new, empty cart
    J-->>C: goes to the profile
```

The order of the last two calls matters. `payed` completes the cart saved in the session and `createNewCart` replaces it, so the new cart must be created only **after** the payment is confirmed. `payed` fails if someone else has just taken the same delivery time.

---

<p align="center">
  <a href="../db/README.md">← Database</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../template/README.md">Templates →</a>
</p>
