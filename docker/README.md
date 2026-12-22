<a id="top"></a>

<p align="center">
  <a href="../README.md"><img src="../docs/assets/banners/docker.svg" width="100%" alt="ChillBurger, Docker: Run everything with one command"></a>
</p>

<p align="center">
  <a href="../README.md"><img src="../docs/assets/nav/home.svg" height="30" alt="Home"></a>
  <a href="../chillburger/README.md"><img src="../docs/assets/nav/app.svg" height="30" alt="App"></a>
  <a href="../chillburger/api/README.md"><img src="../docs/assets/nav/api.svg" height="30" alt="API"></a>
  <a href="../chillburger/db/README.md"><img src="../docs/assets/nav/database.svg" height="30" alt="Database"></a>
  <a href="../chillburger/js/README.md"><img src="../docs/assets/nav/javascript.svg" height="30" alt="JavaScript"></a>
  <a href="../chillburger/template/README.md"><img src="../docs/assets/nav/templates.svg" height="30" alt="Templates"></a>
  <a href="../chillburger/css/README.md"><img src="../docs/assets/nav/styles.svg" height="30" alt="Styles"></a>
  <a href="#top"><img src="../docs/assets/nav/docker-on.svg" height="30" alt="Docker (this page)"></a>
  <a href="../mockup/README.md"><img src="../docs/assets/nav/mockups.svg" height="30" alt="Mockups"></a>
</p>

Docker runs the site without installing PHP, Apache or MySQL. This folder has the settings of the web server; [docker-compose.yml](../docker-compose.yml), in the main folder, puts the pieces together.

**On this page:** [Start](#start) · [What runs](#containers) · [Everyday commands](#commands) · [Settings](#settings) · [Files](#files) · [If something goes wrong](#problems)

## <a id="start" href="#start"><img src="../docs/assets/icons/run.svg" width="28" align="top" alt="#"></a> Start

From the main folder of the project:

```bash
docker compose up -d --build
```

Then open <http://localhost:8080> and log in with one of the [demo accounts](../README.md#demo-accounts). The first start downloads the images and creates the database, so it takes longer than the next ones.

## <a id="containers" href="#containers"><img src="../docs/assets/icons/flow.svg" width="28" align="top" alt="#"></a> What runs

```mermaid
%%{init: {"theme": "base", "flowchart": {"diagramPadding": 40}, "sequence": {"mirrorActors": false}, "themeVariables": {"primaryColor": "#FFF8F0", "primaryTextColor": "#5A3A24", "primaryBorderColor": "#B08968", "lineColor": "#A3734A", "textColor": "#A3734A", "tertiaryColor": "#FFF8F0", "edgeLabelBackground": "#F3E2D0", "clusterBkg": "transparent", "clusterBorder": "#B08968", "titleColor": "#A3734A", "signalColor": "#A3734A", "signalTextColor": "#A3734A", "actorLineColor": "#B08968", "noteBkgColor": "#F3E2D0", "noteTextColor": "#5A3A24", "noteBorderColor": "#B08968"}}}%%
flowchart LR
    B["<b>Browser</b><br/>localhost:8080"]
    subgraph docker["Docker"]
        W["<b>web</b><br/>PHP 8.2 and Apache"]
        D[("<b>db</b><br/>MariaDB 10.11")]
    end
    B --> W --> D
    classDef brown fill:#9C6644,stroke:#7F5539,color:#fff
    class W,D brown
```

- **web** has a copy of the [chillburger/](../chillburger/README.md) folder and starts when the database is ready.
- **db** runs the two [SQL files](../chillburger/db/README.md#files) on first start, to create the tables and the sample data. Only `web` can reach it, not your computer or the network.
- The site answers only on the computer it runs on (`127.0.0.1`).

## <a id="commands" href="#commands"><img src="../docs/assets/icons/bolt.svg" width="28" align="top" alt="#"></a> Everyday commands

| To… | Run |
|:--|:--|
| stop, keeping orders and changes | `docker compose stop` |
| start again | `docker compose start` |
| go back to the sample data | `docker compose down -v` and then `docker compose up -d` |
| see your changes to the code | `docker compose up -d --build` |
| read the PHP errors | `docker compose logs web` |
| open a SQL shell | `docker compose exec db mariadb -uchillburger -pchillburger chillburgerdb` |
| check that everything is running | `docker compose ps` |

Photos uploaded by the manager are inside the `web` container. They survive a `stop`, but not a new container: that happens after a `down`, a change to the code or to the port.

## <a id="settings" href="#settings"><img src="../docs/assets/icons/settings.svg" width="28" align="top" alt="#"></a> Settings

**Another port**, for example 9000:

```bash
CHILLBURGER_PORT=9000 docker compose up -d                # macOS, Linux
$env:CHILLBURGER_PORT=9000; docker compose up -d          # Windows PowerShell
```

**The connection to the database** is in `docker-compose.yml`. The site reads it from these [variables](../chillburger/README.md#configuration):

| Variable | Value |
|:--|:--|
| `DB_HOST` | `db` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `chillburgerdb` |
| `DB_USER`, `DB_PASSWORD` | `chillburger` |

## <a id="files" href="#files"><img src="../docs/assets/icons/folder.svg" width="28" align="top" alt="#"></a> Files

| File | What it does |
|:--|:--|
| [Dockerfile](Dockerfile) | Starts from `php:8.2-apache`, adds `mysqli` and copies the site |
| [apache.conf](apache.conf) | Keeps the `db/` folder from being opened in the browser |
| [php.ini](php.ini) | Italian time zone, errors in the logs instead of in the pages, uploads up to 40 MB |
| [docker-compose.yml](../docker-compose.yml) | The two containers, the port, the scripts that create the database |
| [.dockerignore](../.dockerignore) | Leaves out of the image what the site doesn't need |

## <a id="problems" href="#problems"><img src="../docs/assets/icons/help.svg" width="28" align="top" alt="#"></a> If something goes wrong

| Problem | Solution |
|:--|:--|
| `Cannot connect to the Docker daemon` | Open Docker Desktop and wait until it is running |
| `port is already allocated` | Something else is using port 8080: [choose another one](#settings) |
| The page opens without colours and icons | Bootstrap, icons and fonts come from the internet: check the connection |
| A change to the code doesn't show up | Run `docker compose up -d --build`, then reload the page without the cache |
| A change to the SQL files doesn't show up | They run only when the database is created: go back to the [sample data](#commands) |

---

<p align="center">
  <a href="../chillburger/css/README.md">← Styles</a> &nbsp;·&nbsp;
  <a href="#top">Back to top</a> &nbsp;·&nbsp;
  <a href="../mockup/README.md">Mockups →</a>
</p>
