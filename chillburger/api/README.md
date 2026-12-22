<a id="top"></a>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/banners/api.svg" width="100%" alt="ChillBurger, JSON API: Endpoints, actions and working examples"></a>
</p>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../README.md"><img src="../../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="#top"><img src="../../docs/assets/nav/api-on.svg" height="30" alt="API (this page)"></a>
  <a href="../db/README.md"><img src="../../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="../js/README.md"><img src="../../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="../template/README.md"><img src="../../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="../css/README.md"><img src="../../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="../../docker/README.md"><img src="../../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../../mockup/README.md"><img src="../../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

The [scripts](../js/README.md) of the site ask for data here. Each file is a small PHP endpoint that reads a request, calls [`DatabaseHelper`](../db/README.md#php) and answers in JSON. You can call them from a terminal too.

**On this page:** [The basics](#basics) · [Try it](#try-it) · [Endpoints](#endpoints) · [Errors](#errors) · [Anatomy of an endpoint](#anatomy)

## <a id="basics" href="#basics"><img src="../../docs/assets/icons/flow.svg" width="28" align="top" alt="#"></a> The basics

- Requests are `POST` with form data. The **`action`** field says what to do.
- Who is logged in is kept in the **PHP session**, so a client has to send back the session cookie.
- Almost every reply has a **`success`** field. When something goes wrong, `error` or `message` explains why, in Italian.
- Pictures come back as paths relative to the site, like `./resources/products/veggie-burger.webp`.

## <a id="try-it" href="#try-it"><img src="../../docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Try it

With the site running on Docker, open the menu without logging in:

```bash
curl -s http://localhost:8080/api/api-menu.php | python3 -m json.tool | head -20
```

Then fill a cart as a customer. The cookie saved by the first call identifies you in the next ones:

```bash
API=http://localhost:8080/api

# 1. Log in and save the session cookie
curl -s -c cookies.txt -d action=login -d loginusername=marco.gallo \
     -d loginpassword=hashed_password7 $API/api-login.php

# 2. Open the cart, or get back the one already open
curl -s -b cookies.txt -d action=createCart $API/api-cart.php

# 3. Add a Bacon Cheeseburger (product 1)
curl -s -b cookies.txt -d action=addPers -d idprodotto=1 -d quantita=1 $API/api-cart.php

# 4. Read the total: 14.50 for the burger + 2.50 for the delivery
curl -s -b cookies.txt -d action=getCartPrice $API/api-cart.php
```

The last call answers with the open cart (here on more lines, to read it better):

```json
{
  "order": [
    {
      "idordine": 9,
      "idutente": 7,
      "data_ordine": null,
      "orario": null,
      "completato": 0,
      "timestamp_ordine": "2026-12-22 12:30:00",
      "prezzo_totale": "17.00"
    }
  ],
  "success": true
}
```

Or paste this into the browser console, on any page of the site:

```js
const form = new FormData();
form.append("action", "getall");
form.append("page", 1);

const response = await fetch("api/api-reviews.php", { method: "POST", body: form });
const { data } = await response.json();
console.table(data.reviews);
```

## <a id="endpoints" href="#endpoints"><img src="../../docs/assets/icons/api.svg" width="28" align="top" alt="#"></a> Endpoints

| Endpoint | Used by | What it does |
|:--|:--|:--|
| [api-login](#api-login) | everyone | Log in, register, log out |
| [api-menu, api-order-now, api-burger-details](#api-products) | everyone | Products, categories, ingredients of a burger |
| [api-reviews](#api-reviews) | everyone | Read the reviews; customers write their own |
| [api-cart](#api-cart) | customers | Everything about the cart |
| [api-edit-burger](#api-edit-burger) | customers | Change the ingredients of a burger |
| [api-orders](#api-orders) | customers, manager | Checkout, order history, order states |
| [api-notifications, api-profile](#api-notifications) | customers, manager | Unread notifications, data of the logged-in user |
| [api-manager-menu](#api-manager-menu) | manager | Add, edit and remove products |
| [api-manager-stock, api-manager-add-ingredient](#api-manager-stock) | manager | Quantities and new ingredients |

Open a block to see its actions.

<a id="api-login"></a>
<details>
<summary><b>api-login</b>: log in, register, log out</summary>
<br>

[Source](api-login.php)

| `action` | Send | Get back |
|:--|:--|:--|
| `login` | `loginusername`, `loginpassword` | `loginresult`, with `currentuser` or `loginmsg` |
| `register` | `nome`, `cognome`, `registerusername`, `registerpassword`, `confirmpassword` | `registerresult`, `registermsg` |
| `logout` | | `logoutresult` |

After the login of a customer, call `createCart` on [api-cart](#api-cart): the other cart actions need it.
</details>

<a id="api-products"></a>
<details>
<summary><b>api-menu, api-order-now, api-burger-details</b>: products</summary>
<br>

| Endpoint | Send | Get back |
|:--|:--|:--|
| [api-menu.php](api-menu.php) | nothing, `GET` works too | `products`, `categories` |
| [api-order-now.php](api-order-now.php) | `action=getAllProducts` | `products`, `categories` |
| [api-burger-details.php](api-burger-details.php) | `idprodotto` | `nome`, `image`, `ingredienti` |

</details>

<a id="api-reviews"></a>
<details>
<summary><b>api-reviews</b>: reviews</summary>
<br>

[Source](api-reviews.php)

| `action` | Send | Get back |
|:--|:--|:--|
| `getall` | `page` | `data.reviews` (five), `data.currentPage`, `data.totalPages` |
| `getbyorder` | `idordine` | The review of that order |
| `submit` | `idordine`, `review_title`, `review_rating` (1–5), `review_comment` | `success` |
| `update` | the same fields | `success` |
| `delete` | `idordine` | `success` |

</details>

<a id="api-cart"></a>
<details>
<summary><b>api-cart</b>: the cart</summary>
<br>

[Source](api-cart.php). Burgers can be customized, so each one is a *personalization* with its own id. The other products are identified by `idprodotto`.

| `action` | Send | What it does |
|:--|:--|:--|
| `createCart` | | Gives back the open cart (`idordine`), or creates it |
| `createNewCart` | | Creates a new cart in any case; used after a payment |
| `getProducts` | | Content of the cart: `products` and `personalizations` |
| `getCartPrice` | | Total in `order[0].prezzo_totale`, delivery included |
| `getCartTotalQuantity` | | Number of items in the cart |
| `addPers` | `idprodotto`, `quantita` | Adds a burger |
| `addProd` | `idprodotto`, `quantita` | Adds any other product |
| `modifyPersQuantity` | `idpersonalizzazione`, `quantita` | Changes the quantity **by** `quantita`: `1` adds one, `-1` takes one away |
| `modifyProdQuantity` | `idprodotto`, `quantita` | The same, for any other product |
| `removePers` | `idpersonalizzazione` | Removes a burger |
| `removeProd` | `idprodotto` | Removes any other product |

</details>

<a id="api-edit-burger"></a>
<details>
<summary><b>api-edit-burger</b>: ingredients of a burger in the cart</summary>
<br>

[Source](api-edit-burger.php)

| `action` | Send | What it does |
|:--|:--|:--|
| `getIngredients` | `id` (the `idpersonalizzazione`) | Gives back `product`, the `ingredients` of the recipe and the changes made so far (`personalization`) |
| `modify` | `idpersonalizzazione`, `idingrediente`, `act` | Saves a change: `act` is `aggiunto` (extra portion) or `rimosso` (taken out) |
| `deleteIngredient` | `idpersonalizzazione`, `idingrediente` | Cancels a change and goes back to the recipe |

The new price is computed by the [database](../db/README.md#prices).
</details>

<a id="api-orders"></a>
<details>
<summary><b>api-orders</b>: checkout, history, states</summary>
<br>

[Source](api-orders.php). Only `getDetails` works without logging in: it is used by the public page of a reviewed order.

| `action` | Send | Get back |
|:--|:--|:--|
| `getDetails` | `?idordine=1` in the URL, or nothing for the open cart | `orderCustom` (burgers, one row for each change), `orderStock`, `totalPrice`, `statusInfo` |
| `check_availability` | | `success`, or the `unavailable_items` |
| `getAvailableTimes` | `date` (`YYYY-MM-DD`) | The free delivery times of that day |
| `payed` | `deliveryDate`, `deliveryTime` | `success`: the cart becomes an order |
| `getByUser` | `page` | `orders` of the customer, `currentPage`, `totalPages` |
| `update` | `idordine` | Moves the order to its [next state](../README.md#order-life): `new_status_id`, `new_status_description` |
| `getActiveOrders` | `page`, `perPage` | Manager only |
| `getOrderHistory` | `page`, `perPage` | Manager only |

</details>

<a id="api-notifications"></a>
<details>
<summary><b>api-notifications, api-profile</b>: the logged-in user</summary>
<br>

| Endpoint | `action` | Send | What it does |
|:--|:--|:--|:--|
| [api-notifications.php](api-notifications.php) | `getallnotifications` | | Unread notifications, newest first |
| | `readnotification` | `idnotification` | Marks one as read |
| | `deletenotification` | `idnotification` | Deletes one |
| [api-profile.php](api-profile.php) | | | `userData`: `idutente`, `nome`, `cognome`, `username` |

`api-manager-notifications.php` is an earlier version that the site doesn't use: the manager reads the notifications from here as well.
</details>

<a id="api-manager-menu"></a>
<details>
<summary><b>api-manager-menu</b>: products</summary>
<br>

[Source](api-manager-menu.php)

| Method | Send | What it does |
|:--|:--|:--|
| `GET` | `?action=getProduct&idprodotto=1` | Gives back a product with its recipe |
| `POST` | `action=add`, `name`, `price`, `category`, `ingredients`, `availability`, `image` | Adds a product |
| `POST` | `action=update`, `idprodotto`, the same fields | Edits a product; without `image` the photo stays the same |
| `DELETE` | `?action=delete&idprodotto=1` | Hides a product from the menu; the orders that contain it don't change |

`ingredients` is a JSON list like `[{"id": 1, "qty": 1, "ess": true}]` and only counts for burgers, whose availability [depends on it](../db/README.md#stock). The other products use `availability`. Photos can be `jpg`, `jpeg`, `png` or `webp`.
</details>

<a id="api-manager-stock"></a>
<details>
<summary><b>api-manager-stock, api-manager-add-ingredient</b>: ingredients</summary>
<br>

[api-manager-stock.php](api-manager-stock.php)

| `action` | Send | What it does |
|:--|:--|:--|
| `getallproducts` | | Quantities of `ingredients`, `drinks`, `friedFood`; the stock page shows the ingredients |
| `updateingredientquantity` | `idingrediente`, `quantita` | **Subtracts** `quantita` from the stock: to add 10, send `-10` |
| `updatedrinkquantity` | `idprodotto`, `quantita` | The same, for a product that isn't a burger |
| `getallburgers` | | The recipes of all the burgers |

[api-manager-add-ingredient.php](api-manager-add-ingredient.php)

| Method | Send | What it does |
|:--|:--|:--|
| `GET` | `?action=getIngredient&idingrediente=1` | Gives back an ingredient |
| `POST` | `name`, `price` (the extra charge), `availability`, `image` (optional) | Adds an ingredient |

</details>

## <a id="errors" href="#errors"><img src="../../docs/assets/icons/help.svg" width="28" align="top" alt="#"></a> Errors

| Status | When |
|:--|:--|
| `200` with `success: false` | The most common case: unknown action, missing field, wrong login (`loginresult: false`) |
| `400` | Unknown action on `api-orders`, invalid data on `api-manager-menu` and `api-manager-add-ingredient` |
| `401` | `api-orders` without logging in |
| `403` | A customer asks for a manager-only action |
| `404` | The product, ingredient or user doesn't exist |
| `405` | Wrong HTTP method on `api-manager-menu` and `api-manager-add-ingredient` |
| `415` | Photo in a format that isn't supported, on `api-manager-add-ingredient` |
| `500` | Error in the database; the details are in the [logs](../../docker/README.md#commands) |

> [!NOTE]
> The API is made for the pages of this site, on your own computer. Except for the two actions marked *manager only*, the manager endpoints don't check who is calling.

## <a id="anatomy" href="#anatomy"><img src="../../docs/assets/icons/javascript.svg" width="28" align="top" alt="#"></a> Anatomy of an endpoint

This is the whole [api-burger-details.php](api-burger-details.php), a good starting point for a new one:

```php
<?php
require("../bootstrap.php");                        // session and $dbh, the DatabaseHelper
$result = [];

if (isset($_POST['idprodotto'])) {
    $burger = $dbh->getBurgerWithIngredients($_POST['idprodotto']);
    if ($burger !== null) {
        $burger['image'] = RESOURCES_DIR . "products/" . $burger['image'];
    }
    $result = $burger;
}

header("Content-Type: application/json");
echo json_encode($result);
```

---

<p align="center">
  <a href="../README.md">← The application</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../db/README.md">Database →</a>
</p>
