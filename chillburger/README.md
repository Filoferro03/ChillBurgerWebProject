<a id="top"></a>

<p align="center">
  <a href="../README.md"><img src="../docs/assets/banners/app.svg" width="100%" alt="ChillBurger, The application: Pages, roles and the life of an order"></a>
</p>

<p align="center">
  <a href="../README.md"><img src="../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="#top"><img src="../docs/assets/nav/app-on.svg" height="30" alt="App (this page)"></a>
  <a href="api/README.md"><img src="../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="db/README.md"><img src="../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="js/README.md"><img src="../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="template/README.md"><img src="../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="css/README.md"><img src="../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="../docker/README.md"><img src="../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../mockup/README.md"><img src="../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

This folder is the website: everything Apache serves is in here. Each page is a short PHP file that picks a [template](template/README.md), its [styles](css/README.md) and its [script](js/README.md); the script then asks the [JSON API](api/README.md) for the data.

**On this page:** [Pages](#pages) · [Roles](#roles) · [Life of an order](#order-life) · [Rules](#rules) · [How a page works](#page) · [Folders](#folders) · [Configuration](#configuration)

## <a id="pages" href="#pages"><img src="../docs/assets/icons/app.svg" width="28" align="top" alt="#"></a> Pages

### <a id="public-pages" href="#public-pages"><img src="../docs/assets/icons/home.svg" width="24" align="top" alt="#"></a> For everyone

| Page | What you find | Files |
|:--|:--|:--|
| [index.php](index.php) | Home, with the links to the menu and to the order page | [template](template/homepage.php) |
| [menu.php](menu.php) | All the products, by category | [template](template/menu-main.php) · [script](js/menu.js) |
| [burger-details.php](burger-details.php) | Photo and ingredients of a burger (`?id=1`) | [template](template/burger-details-view.php) · [script](js/burger-details.js) |
| [reviews.php](reviews.php) | The reviews, five at a time | [template](template/reviews-list.php) · [script](js/reviews.js) |
| [public-order-items.php](public-order-items.php) | What was in a reviewed order (`?idordine=1`) | [template](template/public-order-items-main.php) · [script](js/public-order-items.js) |
| [about_us.php](about_us.php) | The story of the restaurant | [template](template/about_us_main.php) |
| [login.php](login.php) | Login and registration | [template](template/login-form.php) · [script](js/login.js) |

### <a id="customer-pages" href="#customer-pages"><img src="../docs/assets/icons/customer.svg" width="24" align="top" alt="#"></a> For customers

| Page | What you do | Files |
|:--|:--|:--|
| [order_now.php](order_now.php) | Filter the products and add them to the cart | [template](template/order_now_main.php) · [script](js/order_now.js) |
| [cart.php](cart.php) | Change quantities, remove products, customize a burger | [template](template/cart-view.php) · [script](js/cart.js) |
| [edit-burger.php](edit-burger.php) | Take ingredients out or double them | [template](template/edit-burger-view.php) · [script](js/edit-burger.js) |
| [checkout.php](checkout.php) | Choose the delivery time and pay | [template](template/payment.php) · [script](js/checkout.js) |
| [profile.php](profile.php) | See your data and orders, confirm a delivery, log out | [template](template/profile-orders.php) · [script](js/profile.js) |
| [order-view.php](order-view.php) | See an order and write, edit or delete its review | [template](template/order-details.php) · [script](js/order-view.js) |
| [notifications.php](notifications.php) | Read the updates on your orders | [template](template/notifications.php) · [script](js/notifications.js) |

### <a id="manager-pages" href="#manager-pages"><img src="../docs/assets/icons/manager.svg" width="24" align="top" alt="#"></a> For the manager

| Page | What you do | Files |
|:--|:--|:--|
| [manager.php](manager.php) | Dashboard with the links to the other pages | [template](template/manager_main.php) · [script](js/manager.js) |
| [manager_orders.php](manager_orders.php) | Move the active orders forward, look at the history | [template](template/manager_orders_main.php) · [script](js/manager-orders.js) |
| [order-details.php](order-details.php) | See the content of an order (`?id=1`) | [template](template/manager_order_details_main.php) · [script](js/manager-orders-view.js) |
| [manager_menu.php](manager_menu.php) | Filter, edit and remove products | [template](template/manager_menu_main.php) · [script](js/manager_menu.js) |
| [manager_edit_burger.php](manager_edit_burger.php) | Add a product, or edit a burger and its recipe | [template](template/manager-edit-burger-main.php) · [script](js/manager-edit-burger.js) |
| [manager_stock.php](manager_stock.php) | Search the ingredients and update quantities | [template](template/manager_stock_main.php) · [script](js/manager_stock.js) |
| [manager_new_ingredient.php](manager_new_ingredient.php) | Add an ingredient | [template](template/manager_new_ingredient_main.php) · [script](js/manager_new_ingredient.js) |
| [manager_notifications.php](manager_notifications.php) | Read about new orders and low stock | [template](template/manager_notifications_main.php) · [script](js/manager_notifications.js) |

## <a id="roles" href="#roles"><img src="../docs/assets/icons/team.svg" width="28" align="top" alt="#"></a> Roles

The header changes with the person using the site:

| | Visitor | Customer | Manager |
|:--|:--|:--|:--|
| **Role in the database** | | `cliente` | `venditore` |
| **Icons in the header** | login | profile, notifications, cart | notifications, dashboard |
| **After the login** | | home page | dashboard |
| **If they open *Ordina ora*** | login form | the order page | a page saying it is for customers only |

> [!NOTE]
> This is a course project meant to run on your own computer. Before putting it online it would need more protection: for example, passwords are stored in plain text and most manager pages don't check the role on the server.

## <a id="order-life" href="#order-life"><img src="../docs/assets/icons/flow.svg" width="28" align="top" alt="#"></a> Life of an order

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
flowchart LR
    S1["1 · In attesa<br/>waiting"]
    S2["2 · In preparazione<br/>being prepared"]
    S3["3 · In consegna<br/>on its way"]
    S4["4 · Consegnato<br/>delivered"]
    S5["5 · Confermato<br/>confirmed"]
    S6["6 · Annullato<br/>cancelled"]
    S1 --> S2 --> S3 --> S4 --> S5
    S1 -. "not enough stock" .-> S6
    classDef brown fill:#9C6644,stroke:#7F5539,color:#fff
    classDef red fill:#C0392B,stroke:#8E2A20,color:#fff
    class S5 brown
    class S6 red
```

| State | How it gets there | What happens | Who is notified |
|:--|:--|:--|:--|
| **In attesa** | The customer pays | The delivery time is taken and a new, empty cart is opened | Manager |
| **In preparazione** | The manager starts it | Ingredients and products are [taken from the stock](db/README.md#stock) | Customer |
| **In consegna** | The manager sends it out | | Customer |
| **Consegnato** | The manager marks it | The profile shows the *Conferma* button | Customer |
| **Confermato** | The customer confirms | The order can be reviewed | Manager |
| **Annullato** | The site cancels it, when something is missing as preparation starts | The stock stays as it was | Customer |

Every change is saved with its date in the `modifiche_stato` table, and the notifications are written by the [database](db/README.md#triggers).

<table>
  <tr>
    <td width="50%" valign="top"><img src="../docs/screenshots/manager-orders.webp" alt="Active orders, each with the button for its next step"><br>The manager moves the order forward…</td>
    <td width="50%" valign="top"><img src="../docs/screenshots/profile.webp" alt="Order history with the confirm button on a delivered order"><br>…and the customer confirms the delivery</td>
  </tr>
</table>

## <a id="rules" href="#rules"><img src="../docs/assets/icons/settings.svg" width="28" align="top" alt="#"></a> Rules

| Rule | Where it is |
|:--|:--|
| A delivery time holds one order; the ones already taken are not shown | `UNIQUE` key on [`ordini`](db/chillburgerdbcreation.sql), `getAvailableTimeSlots()` |
| Deliveries are for today or the next two days, 11:30–14:30 and 18:30–22:30, every 15 minutes | [checkout.js](js/checkout.js), `fasce_orari` table |
| For today, only times more than 30 minutes away | `getAvailableTimeSlots()` in [database.php](db/database.php) |
| Delivery costs €2.50 and is part of the total | `SP_UpdateOrderTotalPrice` |
| The checkout opens only if everything in the cart is available | `checkOrderAvailability()` in [database.php](db/database.php) |
| Essential ingredients, like the bread, can't be changed | `essenziale` in the `composizioni` table |
| The payment is simulated: a number with 13–19 digits, a date that isn't past, a 3 or 4-digit CVV | [checkout.js](js/checkout.js) |
| One review for each order, after the customer has confirmed it | [order-view.js](js/order-view.js), `UNIQUE` key on `recensioni` |
| A new password needs 5 characters, a number and a capital letter | [login.js](js/login.js) |

## <a id="page" href="#page"><img src="../docs/assets/icons/templates.svg" width="28" align="top" alt="#"></a> How a page works

This is the whole [cart.php](cart.php):

```php
<?php
require_once("bootstrap.php");                          // session, functions, database

$templateParams["titolo"] = "Carrello";                 // title of the browser tab
$templateParams["nome"] = "template/cart-view.php";     // content of the page
$templateParams["js"] = array("js/cart.js");            // script that fills it

require("template/base.php");                           // header, content, footer
```

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
sequenceDiagram
    participant B as Browser
    participant P as cart.php
    participant A as api-cart.php
    participant D as Database
    B->>P: opens the cart
    P-->>B: page with an empty cart
    B->>A: getProducts, getCartPrice
    A->>D: queries
    D-->>A: rows
    A-->>B: JSON
    Note over B,P: cart.js builds the list
```

## <a id="folders" href="#folders"><img src="../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Folders

| Folder | What it contains |
|:--|:--|
| [api/](api/README.md) | The endpoints that answer in JSON |
| [css/](css/README.md) | The stylesheets |
| [db/](db/README.md) | Schema, sample data and the class that talks to the database |
| [js/](js/README.md) | One script for each page, plus three shared ones |
| [template/](template/README.md) | The layout and the content of each page |
| [fonts/](fonts) | Leckerli One, the font of the titles |
| [resources/](resources) | Logo and photos. The ones uploaded by the manager go in `products/` and `ingredients/` |
| [utils/](utils/functions.php) | Session helpers: `registerLogin()`, `setUserCart()`, `isUserLoggedIn()`, `isUserClient()`, `isUserAdmin()`, `logout()` |

## <a id="configuration" href="#configuration"><img src="../docs/assets/icons/bolt.svg" width="28" align="top" alt="#"></a> Configuration

[bootstrap.php](bootstrap.php) opens the session and the connection to the database. It reads these variables, which [Docker sets for you](../docker/README.md#settings); without them, it uses the values for XAMPP.

| Variable | Without it |
|:--|:--|
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3307` |
| `DB_USER` | `root` |
| `DB_PASSWORD` | empty |
| `DB_NAME` | `chillburgerdb` |

The session remembers who is logged in (`idutente`, `username`, `nome`, `cognome`, `tipo`) and the cart in use (`idordine`).

---

<p align="center">
  <a href="../README.md">← ChillBurger</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="api/README.md">JSON API →</a>
</p>
