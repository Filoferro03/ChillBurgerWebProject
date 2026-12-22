<a id="top"></a>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/banners/database.svg" width="100%" alt="ChillBurger, Database: Tables, triggers and sample data"></a>
</p>

<p align="center">
  <a href="../../README.md"><img src="../../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../README.md"><img src="../../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="../api/README.md"><img src="../../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="#top"><img src="../../docs/assets/nav/database-on.svg" height="30" alt="Database (this page)"></a>
  <a href="../js/README.md"><img src="../../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="../template/README.md"><img src="../../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="../css/README.md"><img src="../../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="../../docker/README.md"><img src="../../docs/assets/nav/docker.svg" height="30" alt="Docker"></a>
  <a href="../../mockup/README.md"><img src="../../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

This folder has everything about the data: the schema, the sample data and [`DatabaseHelper`](#php), the class the rest of the site uses to read and write. A good part of the logic is in the database itself, as triggers.

**On this page:** [Schema](#schema) · [What the database does by itself](#triggers) · [Sample data](#sample-data) · [Look inside](#shell) · [From PHP](#php) · [Files](#files)

## <a id="schema" href="#schema"><img src="../../docs/assets/icons/map.svg" width="28" align="top" alt="#"></a> Schema

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
erDiagram
    utenti ||--o{ notifiche : ""
    utenti ||--o{ ordini : ""
    fasce_orari ||--o{ ordini : ""
    ordini ||--o| recensioni : ""
    ordini ||--o{ modifiche_stato : ""
    stati_ordine ||--o{ modifiche_stato : ""
    ordini ||--o{ carrelli_prodotti : ""
    ordini ||--o{ personalizzazioni : ""
    prodotti ||--o{ carrelli_prodotti : ""
    prodotti ||--o{ personalizzazioni : ""
    prodotti ||--o{ composizioni : ""
    categorie ||--o{ prodotti : ""
    personalizzazioni ||--o{ modifiche_ingredienti : ""
    ingredienti ||--o{ modifiche_ingredienti : ""
    ingredienti ||--o{ composizioni : ""
```

<sub>`||` one, `o{` many, `o|` one at most. A notification can also point to an order, a product or an ingredient.</sub>

| Area | Table | One row is… |
|:--|:--|:--|
| **Catalog** | `prodotti` | a product; `eliminato` hides it without touching past orders |
| | `categorie` | a category: *Panini*, *Fritti*, *Bevande*, *Dolci* |
| | `ingredienti` | an ingredient, with its stock (`giacenza`) and the extra charge (`sovrapprezzo`) |
| | `composizioni` | an ingredient in the recipe of a burger; `essenziale` ones can't be changed |
| **Orders** | `ordini` | an order; until it is paid (`completato = 0`) it is the **cart** |
| | `personalizzazioni` | a burger in an order |
| | `modifiche_ingredienti` | an ingredient taken out of that burger (`rimosso`) or doubled (`aggiunto`) |
| | `carrelli_prodotti` | any other product in an order |
| | `fasce_orari` | a possible delivery time |
| | `stati_ordine` | one of the six [states](../README.md#order-life) |
| | `modifiche_stato` | the moment an order entered a state |
| **People** | `utenti` | a customer (`cliente`) or a manager (`venditore`) |
| | `recensioni` | the review of an order |
| | `notifiche` | a notification; `vista` says if it has been read |

## <a id="triggers" href="#triggers"><img src="../../docs/assets/icons/bolt.svg" width="28" align="top" alt="#"></a> What the database does by itself

18 triggers and 2 procedures react to every change, whether it comes from the site or from a SQL shell.

### <a id="prices" href="#prices"><img src="../../docs/assets/icons/styles.svg" width="24" align="top" alt="#"></a> Prices

1. A burger enters the cart at the price of its product.
2. Every **extra** ingredient adds its `sovrapprezzo`. Taking one out doesn't lower the price.
3. The total of the order is burgers + other products + **€2.50** for the delivery, computed again at every change.

*Example:* a Bacon Cheeseburger (€14.50) with extra cheddar (€0.80) costs €15.30. With the delivery, the order is €17.80.

### <a id="stock" href="#stock"><img src="../../docs/assets/icons/folder.svg" width="24" align="top" alt="#"></a> Availability and stock

**Availability** (`prodotti.disponibilita`) of a burger is never written by hand: it is how many can be made with the ingredients left. For each ingredient of the recipe, the stock is divided by the quantity needed; the smallest result, rounded down, is the availability. It is computed again whenever the stock or the recipe changes.

**Stock** goes down when an order becomes *In preparazione*: the ingredients of each burger, with its changes, and the other products. If even one is missing, the database refuses the whole operation (`SIGNAL SQLSTATE '45000'`), nothing is taken and the site moves the order to *Annullato*.

### <a id="notifications" href="#notifications"><img src="../../docs/assets/icons/bell.svg" width="24" align="top" alt="#"></a> Notifications

| When | Who is notified |
|:--|:--|
| An order is paid, or its delivery is confirmed | the manager |
| An order becomes *In preparazione*, *In consegna*, *Consegnato* or *Annullato* | the customer |
| A product or an ingredient drops to **3 or fewer** | the manager |

See it happen: with 2 vegan patties left, the four burgers that need one drop to 2 as well, and the manager gets five notifications.

```sql
UPDATE ingredienti SET giacenza = 2 WHERE nome = 'hamburger vegano';

SELECT nome, disponibilita FROM prodotti WHERE disponibilita <= 3 AND idcategoria = 1;
SELECT titolo FROM notifiche ORDER BY idnotifica DESC LIMIT 5;
```

```
+------------------+---------------+
| nome             | disponibilita |
+------------------+---------------+
| Veggie Burger    |             2 |
| Zucchini Delight |             2 |
| Melanzana Veggie |             2 |
| Green Garden     |             2 |
+------------------+---------------+
+-------------------------------------------+
| titolo                                    |
+-------------------------------------------+
| Scorte Basse: hamburger vegano            |
| Prodotto in Esaurimento: Green Garden     |
| Prodotto in Esaurimento: Melanzana Veggie |
| Prodotto in Esaurimento: Zucchini Delight |
| Prodotto in Esaurimento: Veggie Burger    |
+-------------------------------------------+
```

<details>
<summary><b>All the triggers and procedures</b></summary>
<br>

| Table | Trigger | What it does |
|:--|:--|:--|
| `personalizzazioni` | `trg_before_personalizzazione_insert_set_base_price` | Copies the price of the product |
| `modifiche_ingredienti` | `trg_after_modifiche_ingredienti_insert_update_price`<br>`trg_after_modifiche_ingredienti_delete_update_price` | Compute the price with the extra ingredients |
| `personalizzazioni` | `trg_after_personalizzazioni_insert_update_order_total`<br>`trg_after_personalizzazioni_update_update_order_total`<br>`trg_after_personalizzazioni_delete_update_order_total` | Compute the total of the order |
| `carrelli_prodotti` | `trg_after_carrelli_prodotti_insert_update_order_total`<br>`trg_after_carrelli_prodotti_update_update_order_total`<br>`trg_after_carrelli_prodotti_delete_update_order_total` | Compute the total of the order |
| `composizioni` | `trg_after_composition_insert_manage_availability`<br>`trg_after_composition_update_manage_availability`<br>`trg_after_composition_delete_manage_availability` | Compute the availability of the burger |
| `ingredienti` | `trg_after_ingredient_update_manage_availability` | Computes the availability of every burger that uses the ingredient |
| `ordini` | `trg_after_order_update_set_completed_status` | Puts a paid order in the first state |
| `modifiche_stato` | `trg_process_order_stock_on_preparation_atomic` | Takes ingredients and products from the stock |
| `modifiche_stato` | `trg_after_modifiche_stato_notification` | Notifies the customer or the manager |
| `ingredienti` | `trg_after_ingredienti_update_low_stock_notification` | Notifies the manager |
| `prodotti` | `trg_after_prodotti_update_low_availability_notification` | Notifies the manager |

| Procedure | What it does |
|:--|:--|
| `SP_UpdateOrderTotalPrice(order)` | Total of an order, with the delivery |
| `SP_UpdateProductAvailability(product)` | Availability of a burger |

</details>

## <a id="sample-data" href="#sample-data"><img src="../../docs/assets/icons/stack.svg" width="28" align="top" alt="#"></a> Sample data

| What | Details |
|:--|:--|
| **33 products** | 12 burgers, 7 fried dishes, 7 drinks, 7 desserts |
| **24 ingredients** | in 63 recipe rows, 34 of them essential |
| **7 users** | 1 manager and 6 customers: the [demo accounts](../../README.md#demo-accounts) |
| **8 orders, 6 reviews** | the history of the customers |
| **30 delivery times** | every 15 minutes, 11:30–14:30 and 18:30–22:30 |

## <a id="shell" href="#shell"><img src="../../docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Look inside

With the site running on Docker, open a SQL shell from the main folder of the project:

```bash
docker compose exec db mariadb -uchillburger -pchillburger chillburgerdb
```

Some queries to start from:

```sql
SHOW TABLES;

-- The recipe of a burger
SELECT i.nome, c.quantita, c.essenziale
FROM composizioni c JOIN ingredienti i USING (idingrediente)
WHERE c.idprodotto = 1;

-- The history of an order (the sample ones only have the last state: place one to see them all)
SELECT s.descrizione, m.timestamp_modifica
FROM modifiche_stato m JOIN stati_ordine s USING (idstato)
WHERE m.idordine = 1 ORDER BY s.idstato;
```

To go back to the sample data, [reset the containers](../../docker/README.md#commands). With XAMPP, use phpMyAdmin and import the two SQL files again.

## <a id="php" href="#php"><img src="../../docs/assets/icons/app.svg" width="28" align="top" alt="#"></a> From PHP

[bootstrap.php](../bootstrap.php) creates `$dbh`, an object of the `DatabaseHelper` class. It is the only place with SQL queries: about 80 methods, and the values always go through prepared statements.

```php
$burger = $dbh->getBurgerWithIngredients(1);
echo $burger["nome"];                             // Bacon Cheeseburger
echo implode(", ", $burger["ingredienti"]);       // pane, hamburger di manzo, ketchup, …
```

| Area | Some methods |
|:--|:--|
| Users | `checkLogin` `registerUser` `getUserDataByUsername` |
| Products | `getAllProducts` `getBurgerWithIngredients` `insertProduct` `updateProduct` `deleteProduct` |
| Cart | `createEmptyOrder` `addProductToCart` `createPersonalization` `addIngredientModification` |
| Orders | `getAvailableTimeSlots` `checkOrderAvailability` `updateStatusToPayed` `advanceOrderStatus` `getOrderDetails` |
| Reviews | `getReviews` `insertReview` `updateReview` `deleteReview` |
| Stock and notifications | `getAllIngredients` `updateIngredientQuantity` `getNotificationsByUserId` |

## <a id="files" href="#files"><img src="../../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Files

| File | What it is |
|:--|:--|
| [chillburgerdbcreation.sql](chillburgerdbcreation.sql) | Tables, triggers and procedures. It **deletes and creates** the `chillburgerdb` database |
| [DbPopulation.sql](DbPopulation.sql) | The sample data |
| [database.php](database.php) | The `DatabaseHelper` class |
| [ChillBurger.lun](ChillBurger.lun) | The model of the database, to open with [DB-MAIN](https://www.db-main.eu/) |
| [ChillBurger.ddl](ChillBurger.ddl) | The SQL generated from that model |

---

<p align="center">
  <a href="../api/README.md">← JSON API</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../js/README.md">JavaScript →</a>
</p>
