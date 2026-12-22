<a id="top"></a>

<p align="center">
  <a href="#getting-started"><img src="docs/assets/banner.svg" width="100%" alt="ChillBurger: order it, customize it, track it. The online shop and back office of a burger restaurant"></a>
</p>

<p align="center">
  <a href="#getting-started"><img src="docs/assets/nav/btn-run.svg" height="46" alt="Run it"></a>&nbsp;
  <a href="#screenshots"><img src="docs/assets/nav/btn-screenshots.svg" height="46" alt="Screenshots"></a>&nbsp;
  <a href="#explore"><img src="docs/assets/nav/btn-explore.svg" height="46" alt="Explore the code"></a>&nbsp;
  <a href="#demo-accounts"><img src="docs/assets/nav/btn-accounts.svg" height="46" alt="Demo accounts"></a>
</p>

<p align="center">
  <a href="chillburger/README.md"><img src="https://img.shields.io/badge/PHP_8-9C6644?logo=php&logoColor=white" alt="PHP 8"></a>
  <a href="chillburger/db/README.md"><img src="https://img.shields.io/badge/MySQL_%2F_MariaDB-9C6644?logo=mariadb&logoColor=white" alt="MySQL / MariaDB"></a>
  <a href="chillburger/js/README.md"><img src="https://img.shields.io/badge/JavaScript_ES6+-9C6644?logo=javascript&logoColor=white" alt="JavaScript ES6+"></a>
  <a href="chillburger/css/README.md"><img src="https://img.shields.io/badge/Bootstrap_5.3-9C6644?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3"></a>
  <a href="docker/README.md"><img src="https://img.shields.io/badge/Docker_Compose-9C6644?logo=docker&logoColor=white" alt="Docker Compose"></a>
  <a href="#xampp"><img src="https://img.shields.io/badge/XAMPP-9C6644?logo=xampp&logoColor=white" alt="XAMPP"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-9C6644?labelColor=7F5539" alt="MIT license"></a>
</p>

ChillBurger is the website of a fictional burger restaurant. **Customers** browse the menu, change the ingredients of a burger, choose a delivery time and follow the order until it arrives. **The manager** takes care of orders, menu and stock.

It is written in plain PHP and JavaScript, without a framework. The database does part of the work by itself: its [triggers](chillburger/db/README.md#triggers) keep prices, stock and notifications up to date. The interface is in Italian.

> **University project** for the *Web Technologies* course (a.y. 2024/2025), bachelor's degree in [Computer Science and Engineering](https://corsi.unibo.it/laurea/IngegneriaScienzeInformatiche) at the [University of Bologna](https://www.unibo.it/).
>
> *😎 **Small flex:** we received the highest possible score from the professors. 😎*

## <a id="screenshots" href="#screenshots"><img src="docs/assets/icons/screenshots.svg" width="28" align="top" alt="#"></a> Screenshots

<p align="center">
  <img src="docs/screenshots/overview.webp" width="100%" alt="ChillBurger on a computer and on a phone">
</p>

<table>
  <tr>
    <td width="50%" valign="top"><img src="docs/screenshots/order.webp" alt="Order page with category filters and product cards"><br><b>Order</b>: filter by category and add with one click</td>
    <td width="50%" valign="top"><img src="docs/screenshots/customize.webp" alt="Ingredients of a burger with minus and plus buttons"><br><b>Customize</b>: take an ingredient out or double it</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/screenshots/order-details.webp" alt="Order details with the changes made to the burger, the total and the review"><br><b>Follow</b>: check an order and leave a review</td>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-orders.webp" alt="Manager page with the active orders and a button to move each one forward"><br><b>Manage</b>: move each order to its next step</td>
  </tr>
</table>

<details>
<summary><b>More customer pages</b>: home, menu, cart, checkout, profile, notifications, reviews, login, about us</summary>
<br>
<table>
  <tr>
    <td width="33%" valign="top"><img src="docs/screenshots/home.webp" alt="Home page"><br>Home</td>
    <td width="33%" valign="top"><img src="docs/screenshots/menu.webp" alt="Menu page"><br>Menu</td>
    <td width="33%" valign="top"><img src="docs/screenshots/cart.webp" alt="Cart page"><br>Cart</td>
  </tr>
  <tr>
    <td width="33%" valign="top"><img src="docs/screenshots/checkout.webp" alt="Checkout page with delivery time and payment"><br>Checkout</td>
    <td width="33%" valign="top"><img src="docs/screenshots/profile.webp" alt="Profile page with the order history"><br>Profile</td>
    <td width="33%" valign="top"><img src="docs/screenshots/notifications.webp" alt="Customer notifications"><br>Notifications</td>
  </tr>
  <tr>
    <td width="33%" valign="top"><img src="docs/screenshots/reviews.webp" alt="Reviews page"><br>Reviews</td>
    <td width="33%" valign="top"><img src="docs/screenshots/login.webp" alt="Login and registration page"><br>Login</td>
    <td width="33%" valign="top"><img src="docs/screenshots/about.webp" alt="About us page"><br>About us</td>
  </tr>
</table>
</details>

<details>
<summary><b>More manager pages</b>: dashboard, menu, recipe, stock, notifications</summary>
<br>
<table>
  <tr>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-dashboard.webp" alt="Manager dashboard"><br>Dashboard</td>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-stock.webp" alt="Stock page with low and finished ingredients"><br>Stock</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-menu.webp" alt="Menu management page"><br>Menu</td>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-recipe.webp" alt="Form to edit a burger and its recipe"><br>Recipe of a burger</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/screenshots/manager-notifications.webp" alt="Manager notifications about low stock"><br>Notifications</td>
    <td width="50%"></td>
  </tr>
</table>
</details>

<details>
<summary><b>On a phone</b></summary>
<br>
<table>
  <tr>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-home.webp" alt="Home page on a phone"><br>Home</td>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-menu.webp" alt="Menu on a phone"><br>Menu</td>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-order.webp" alt="Order page on a phone"><br>Order</td>
  </tr>
  <tr>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-customize.webp" alt="Burger customization on a phone"><br>Customize</td>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-cart.webp" alt="Cart on a phone"><br>Cart</td>
    <td width="33%" valign="top"><img src="docs/screenshots/mobile-order-details.webp" alt="Order details on a phone"><br>Order details</td>
  </tr>
</table>
</details>

## <a id="explore" href="#explore"><img src="docs/assets/icons/map.svg" width="28" align="top" alt="#"></a> Explore the project

Every part of the project has its own page, with diagrams, examples and links to the code.

<p align="center">
  <a href="chillburger/README.md"><img src="docs/assets/cards/app.svg" width="400" alt="The application: Every page, who can use it and how an order moves forward"></a>
  <a href="chillburger/api/README.md"><img src="docs/assets/cards/api.svg" width="400" alt="JSON API: Endpoints, parameters and examples you can run"></a>
  <a href="chillburger/db/README.md"><img src="docs/assets/cards/database.svg" width="400" alt="Database: 14 tables, 18 triggers and the rules they enforce"></a>
  <a href="chillburger/js/README.md"><img src="docs/assets/cards/javascript.svg" width="400" alt="JavaScript: Page scripts, shared helpers and how the UI updates"></a>
  <a href="chillburger/template/README.md"><img src="docs/assets/cards/templates.svg" width="400" alt="Templates: The shared layout and how to add a new page"></a>
  <a href="chillburger/css/README.md"><img src="docs/assets/cards/styles.svg" width="400" alt="Styles: Palette, fonts and the responsive layout"></a>
  <a href="docker/README.md"><img src="docs/assets/cards/docker.svg" width="400" alt="Docker: Containers, settings and troubleshooting"></a>
  <a href="mockup/README.md"><img src="docs/assets/cards/mockups.svg" width="400" alt="Mockups: The first wireframes next to the finished pages"></a>
</p>

Or start from a question:

| I want to know… | Go to |
|:--|:--|
| how an order goes from the cart to the front door | [Life of an order](chillburger/README.md#order-life) |
| who computes the price of a customized burger | [Prices](chillburger/db/README.md#prices) |
| what happens when an ingredient runs out | [Availability and stock](chillburger/db/README.md#stock) |
| how to call the API from a terminal | [Try the API](chillburger/api/README.md#try-it) |
| how to add a page to the site | [Add a page](chillburger/template/README.md#add-a-page) |
| where the colours are | [Palette](chillburger/css/README.md#palette) |
| how to change the port or read the logs | [Everyday commands](docker/README.md#commands) |
| how much the site changed from the first sketches | [Design and result](mockup/README.md#desktop) |

## <a id="features" href="#features"><img src="docs/assets/icons/features.svg" width="28" align="top" alt="#"></a> Features

### <a id="for-customers" href="#for-customers"><img src="docs/assets/icons/customer.svg" width="24" align="top" alt="#"></a> For customers

- **Menu**: 33 products in four categories, and a page for every burger with its ingredients.
- **Customization**: take an ingredient out or add an extra portion; the price follows. [How it works](chillburger/js/README.md#customization)
- **Checkout**: choose a free delivery time, today or in the next two days. The payment is simulated. [The rules](chillburger/README.md#rules)
- **Order tracking**: a notification at every step, with a red dot on the bell. [Life of an order](chillburger/README.md#order-life)
- **Reviews**: one for each order, once its delivery is confirmed.

### <a id="for-the-manager" href="#for-the-manager"><img src="docs/assets/icons/manager.svg" width="24" align="top" alt="#"></a> For the manager

- **Orders**: see the active ones and the history, and move each order to its next step.
- **Menu**: add, edit and remove products, with photo, price and recipe.
- **Stock**: search the ingredients, filter the ones running low and update quantities.
- **Automatic availability**: how many burgers can still be sold depends on the ingredients left. [How it works](chillburger/db/README.md#stock)
- **Alerts**: a notification for every new order and when a product or an ingredient drops to 3 or fewer.

## <a id="tech-stack" href="#tech-stack"><img src="docs/assets/icons/stack.svg" width="28" align="top" alt="#"></a> Tech Stack

| Layer | Technology | Read more |
|:--|:--|:--|
| **Frontend** | HTML5, CSS3, JavaScript (ES6+), [Bootstrap 5.3](https://getbootstrap.com/) | [JavaScript](chillburger/js/README.md), [Styles](chillburger/css/README.md) |
| **Backend** | [PHP 8](https://www.php.net/) without a framework, JSON API | [Application](chillburger/README.md), [API](chillburger/api/README.md), [Templates](chillburger/template/README.md) |
| **Database** | [MySQL](https://www.mysql.com/) or [MariaDB](https://mariadb.org/): 14 tables, 18 triggers, 2 procedures | [Database](chillburger/db/README.md) |
| **Server** | Apache, with [Docker Compose](https://docs.docker.com/compose/) or [XAMPP](https://www.apachefriends.org/) | [Docker](docker/README.md) |
| **Icons and fonts** | [Font Awesome 6.4](https://fontawesome.com/), [Nunito](https://fonts.google.com/specimen/Nunito), [Leckerli One](https://fonts.google.com/specimen/Leckerli+One) | [Styles](chillburger/css/README.md#fonts) |

## <a id="getting-started" href="#getting-started"><img src="docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Getting Started

Run the site with **Docker** (nothing to configure) or with **XAMPP**, then log in with one of the [demo accounts](#demo-accounts). Keep the internet connection on: Bootstrap, icons and fonts are loaded from there.

### <a id="docker" href="#docker"><img src="docs/assets/icons/docker.svg" width="24" align="top" alt="#"></a> Option 1: Docker (recommended)

You only need [Docker](https://docs.docker.com/get-docker/) with Compose.

```bash
git clone https://github.com/Filoferro03/ChillBurgerWebProject.git
cd ChillBurgerWebProject
docker compose up -d --build
```

Then open <http://localhost:8080>. The database is created and filled with sample data on first start.

```bash
docker compose stop       # stop, keeping orders and changes
docker compose start      # start again
docker compose down -v    # remove everything; the next "up" starts from the sample data
```

Port 8080 already taken? Use another one: `CHILLBURGER_PORT=9000 docker compose up -d`. The [Docker page](docker/README.md) has the PowerShell version, the logs and the solutions to common problems.

### <a id="xampp" href="#xampp"><img src="docs/assets/icons/settings.svg" width="24" align="top" alt="#"></a> Option 2: XAMPP

You need [XAMPP](https://www.apachefriends.org/) with PHP 8.0 or newer.

1. **Clone the repository** into the `htdocs` folder of XAMPP:
   ```bash
   cd /Applications/XAMPP/xamppfiles/htdocs   # macOS
   # cd C:\xampp\htdocs                       # Windows
   git clone https://github.com/Filoferro03/ChillBurgerWebProject.git
   ```
2. **Start Apache and MySQL** from the XAMPP control panel.
3. **Create the database**: open [phpMyAdmin](http://localhost/phpmyadmin) and import these two files, in this order:
   1. [`chillburger/db/chillburgerdbcreation.sql`](chillburger/db/chillburgerdbcreation.sql) (tables, triggers and procedures)
   2. [`chillburger/db/DbPopulation.sql`](chillburger/db/DbPopulation.sql) (sample data)
4. **Check the port of MySQL**. The site connects as `root`, without a password, on port `3307`. XAMPP normally uses `3306`: in that case, change it in [`chillburger/bootstrap.php`](chillburger/bootstrap.php):
   ```php
   (int) (getenv("DB_PORT") ?: 3306)
   ```
5. **Open the site**: <http://localhost/ChillBurgerWebProject/chillburger/>

### <a id="demo-accounts" href="#demo-accounts"><img src="docs/assets/icons/accounts.svg" width="24" align="top" alt="#"></a> Demo accounts

The sample data includes these accounts, with both Docker and XAMPP.

| Role | Username | Password | What you find |
|:--|:--|:--|:--|
| **Manager** | `admin` | `password123` | Orders, menu, stock and notifications |
| **Customer** | `mario.rossi` | `hashed_password1` | 2 past orders, 1 still to review |
| **Customer** | `giuseppe.gialli` | `hashed_password4` | 3 past orders, 1 still to review |
| **Customer** | `laura.bruni` | `hashed_password6` | 2 past orders, both reviewed |
| **Customer** | `anna.verdi` | `hashed_password3` | 1 past order, reviewed |
| **Customer** | `francesca.neri` | `hashed_password5` | No orders yet |
| **Customer** | `marco.gallo` | `hashed_password7` | No orders yet |

You can also register a new customer from the login page. This is a demo that stores passwords in plain text, so don't use a real one.

### <a id="tour" href="#tour"><img src="docs/assets/icons/map.svg" width="24" align="top" alt="#"></a> Suggested tour

Keep the two accounts open side by side, using a private window for one of them.

1. **As `mario.rossi`**, open *Ordina ora* and add a burger with **+**. In the cart, press *Modifica* to change its ingredients, then go to the checkout. The payment is simulated: any number with 13 to 19 digits works, with a future date and a 3-digit CVV.
2. **As `admin`**, open *Ordini* and move the new order forward until it is *Consegnato* (delivered).
3. **Back as `mario.rossi`**, look at the notifications, confirm the delivery from the profile and leave a review.

## <a id="how-it-works" href="#how-it-works"><img src="docs/assets/icons/flow.svg" width="28" align="top" alt="#"></a> How it works

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
flowchart LR
    B["<b>Browser</b><br/>HTML, CSS, JavaScript"]
    A["<b>JSON API</b><br/>api/*.php"]
    H["<b>DatabaseHelper</b><br/>db/database.php"]
    D[("<b>Database</b><br/>tables and triggers")]
    P["<b>Pages</b><br/>PHP and templates"]
    B -- "asks for data" --> A
    A --> H
    H -- "SQL" --> D
    B -- "opens a page" --> P
    classDef brown fill:#9C6644,stroke:#7F5539,color:#fff
    class B,D brown
```

1. A **page** puts together the layout and one template, and sends it to the browser almost empty. [Templates](chillburger/template/README.md)
2. Its **script** asks the API for the data and builds the content. [JavaScript](chillburger/js/README.md)
3. The **API** checks the request and calls `DatabaseHelper`, the only class that talks to the database. [API](chillburger/api/README.md)
4. The **database** stores the data and updates everything that depends on it. [Database](chillburger/db/README.md)

## <a id="project-structure" href="#project-structure"><img src="docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Project structure

<pre>
ChillBurgerWebProject/
├── <a href="chillburger/README.md">chillburger/</a>           the website
│   ├── <a href="chillburger/api/README.md">api/</a>               JSON endpoints
│   ├── <a href="chillburger/css/README.md">css/</a>               stylesheets
│   ├── <a href="chillburger/db/README.md">db/</a>                schema, sample data, DatabaseHelper
│   ├── <a href="chillburger/js/README.md">js/</a>                one script for each page
│   ├── <a href="chillburger/template/README.md">template/</a>          layout and content of the pages
│   ├── <a href="chillburger/README.md#folders">fonts/, resources/, utils/</a>
│   └── <a href="chillburger/README.md#pages">*.php</a>              the pages
├── <a href="docker/README.md">docker/</a>                image and server settings
├── <a href="mockup/README.md">mockup/</a>                the first designs
├── <a href="docs">docs/</a>                  pictures used in these pages
├── <a href="docker-compose.yml">docker-compose.yml</a>     website and database containers
├── <a href="ReportWeb.pdf">ReportWeb.pdf</a>          project report, in Italian
└── <a href="LICENSE">LICENSE</a>
</pre>

## <a id="contributing" href="#contributing"><img src="docs/assets/icons/contribute.svg" width="28" align="top" alt="#"></a> Contributing

Contributions are welcome:

1. **Fork** the repository and create a branch: `git checkout -b feature/amazing-feature`
2. **Commit** your changes: `git commit -m 'Add amazing feature'`
3. **Push** the branch: `git push origin feature/amazing-feature`
4. **Open** a pull request

## <a id="authors" href="#authors"><img src="docs/assets/icons/team.svg" width="28" align="top" alt="#"></a> Authors

- **Daniel Ariyo**: [@DanAriyo](https://github.com/DanAriyo)
- **Riccardo Balzani**: [@FrittatinaDiBucatini09](https://github.com/FrittatinaDiBucatini09)
- **Filippo Ferretti**: [@Filoferro03](https://github.com/Filoferro03)

## <a id="license" href="#license"><img src="docs/assets/icons/license.svg" width="28" align="top" alt="#"></a> License

Released under the [MIT License](LICENSE).

---

<p align="center">
  Made with ❤️ and 🍔 at the <strong>University of Bologna</strong><br>
  <a href="#top">Back to top</a>
</p>
