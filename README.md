# 🚢 CargoTrace: Global Shipment Visibility & Tracking Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Automated Tests](https://img.shields.io/badge/Tests-19%20Passed%20(100%25)-success?style=for-the-badge&logo=githubactions&logoColor=white)]()
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

**CargoTrace** is an enterprise-grade maritime cargo tracking and visibility platform engineered for cross-border container shipping logistics. Designed to fulfill the Final Project (UAS) requirements for **Web Programming 2**, the system delivers real-time container journey visualization, automated delay detection (SLA engine), external meteorological satellite telemetry, and a secure RESTful API with token-based authorization.

---

## 🌟 Key Capabilities

1. **Interactive Maritime Route Visualization (Leaflet.js + OpenStreetMap)**
   - Zero-dependency on paid map billing (no Google Maps API fees or credit cards required).
   - Dynamic polyline route generation linking Port of Origin $\rightarrow$ Sea Transit Checkpoints $\rightarrow$ Port of Destination.
   - Interactive waypoint markers with coordinate popups and live marine weather conditions.

2. **Deterministic Delay & SLA Engine (Slide 08)**
   - Mathematical difference calculation between contractual Expected Arrival (SLA) and dynamic Estimated Arrival Time (ETA).
   - Configurable severity classifications:
     - $\le 24\text{ hours} \rightarrow \mathbf{LOW}$
     - $24\text{--}72\text{ hours} \rightarrow \mathbf{MEDIUM}$ (e.g. tropical storm rerouting)
     - $> 72\text{ hours} \rightarrow \mathbf{HIGH}$ (critical operational anomaly)

3. **Strict State Machine Lifecycle (Slide 06)**
   - Whitelist-enforced state transitions (`CREATED` $\rightarrow$ `BOOKED` $\rightarrow$ `PICKED_UP` $\rightarrow$ `IN_TRANSIT` $\rightarrow$ `DELIVERED`).
   - Prevents illegal status jumping and locks terminal states (`DELIVERED` & `CANCELLED`) permanently.

4. **Live Satellite Weather Telemetry (Slide 09)**
   - Real-time meteorological integration powered by the free Open-Meteo Satellite API.
   - Graceful offline fallback mechanism ensuring resilience against internet timeouts during demonstrations.

5. **RESTful API v1 with Sanctum & Strict Authorization (Slide 13)**
   - Public tracking endpoints for third-party consumers without credentials.
   - Protected endpoints guarded by Bearer tokens and role capabilities.
   - Strict tenant-level isolation: Customers are forbidden (403 Forbidden) from viewing or altering competitor shipments.

---

## 🏛️ Architecture & Clean Code Design

The system enforces a **Service Layer Architecture**, keeping controllers thin and isolating domain business logic into dedicated services:

```
[Browser / REST Client]
          │
          ▼
   [HTTP Routes] ────────► Web & API Sanctum Middleware
          │
          ▼
   [Controllers] ────────► Request Validation & JSON/Blade Response
          │
          ▼
  [Service Layer]
   ├── ShipmentService   (Tracking number generator & State Machine guard)
   ├── TrackingService   (Append-only chronological event logging)
   ├── EtaService        (Deterministic delay & severity calculator)
   ├── ExceptionService  (Incident workflow & automated delay adjustment)
   └── WeatherService    (Open-Meteo satellite integration with caching)
          │
          ▼
  [Eloquent Models] ─────► Relational constraints & Mass-assignment guards
          │
          ▼
   [MySQL Database]
```

---

## 📊 Entity Relationship Diagram (ERD) & Data Model (Slide 11 & 18)

The relational schema is normalized to 3NF, ensuring strict referential integrity, indexing on frequent search keys (`tracking_number`, `customer_id`), and append-only constraints for telemetry logs:

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "places / owns (customer_id)"
    USERS ||--o{ TRACKING_EVENTS : "records (operator_id)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports (logged_by)"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "triggers"
    CARRIERS ||--o{ SHIPMENTS : "operates"
    LOCATIONS ||--o{ SHIPMENTS : "origin_port"
    LOCATIONS ||--o{ SHIPMENTS : "destination_port"
    LOCATIONS ||--o{ TRACKING_EVENTS : "checkpoint_location"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "chronological_timeline"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "incidents"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "ADMIN | OPERATOR | CUSTOMER"
        string company_name
    }
    CARRIERS {
        bigint id PK
        string name "Maersk, Evergreen, Samudera"
        string code "MSK, EMC, SMDR"
        boolean is_active
    }
    LOCATIONS {
        bigint id PK
        string name "Port of Tanjung Priok, etc."
        string code "IDJKT, SGSIN, etc."
        decimal latitude
        decimal longitude
    }
    SHIPMENTS {
        bigint id PK
        string tracking_number UK "CRG-YYYYMM-XXXX"
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        string current_status "CREATED|BOOKED|PICKED_UP|IN_TRANSIT|DELIVERED|CANCELLED"
        string delay_status "ON_TIME | DELAYED"
        integer delay_hours
        datetime estimated_arrival
    }
    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string description
        string hs_code "e.g. 0901.11"
        decimal weight_kg
    }
    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        string status
        string location_name
        decimal latitude
        decimal longitude
        decimal temperature
        string weather_desc
        datetime occurred_at
    }
    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        string exception_type "WEATHER_DELAY, CUSTOMS_HOLD, etc."
        string severity "LOW | MEDIUM | HIGH"
        integer delay_impact_hours
        string status "OPEN | INVESTIGATING | RESOLVED"
    }
```

### 📖 Data Dictionary Summary
- **`shipments`**: The central entity governing container journeys, tracking numbers (`CRG-YYYYMM-XXXX`), ETA SLA, and state machine transitions.
- **`tracking_events`**: Append-only telemetry ledger storing physical checkpoints, geographic coordinates, and satellite meteorological conditions.
- **`shipment_exceptions`**: Disruption incidents triggered during maritime transport (e.g., typhoon re-routing, customs inspection) that recalculate dynamic ETAs.
- **`shipment_items`**: Cargo manifest containing description, Harmonized System (HS) tariff classification code, and metric weight.
- **`locations` & `carriers`**: Standardized master data representing global seaports (with latitude/longitude coordinates) and vetted ocean shipping lines.

---

## 👥 Pre-Configured Demo Accounts

All seeded accounts share the default password: **`password123`**

| Role | Email | Organization | Permissions |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.com` | CargoTrace Global HQ | Full system oversight, audit trails, and configuration management |
| **Terminal Operator** | `operator@cargotrace.com` | JICT Tanjung Priok | Field checkpoint logging, exception reporting, and status updates |
| **Customer 1** | `customer@cargotrace.com` | PT Nusantara Agri Ekspor | Export shipment monitoring, manifest inspection, delay alerts |
| **Customer 2** | `customer2@cargotrace.com` | Asia Pacific Semiconductor Ltd | Independent account used to verify 403 authorization boundary tests |

---

## 🚢 Seeded Maritime Reference Scenarios

| Tracking Number | Carrier | Route | Commodity (HS Code) | Scenario / Operational State |
| :--- | :--- | :--- | :--- | :--- |
| **`CRG-2026-0001`** | Samudera Indonesia | Jakarta $\rightarrow$ Singapore | Gayo Arabica Coffee (`0901.11`) | **ON-TIME & IN-TRANSIT**: Navigating Bangka Strait on schedule. |
| **`CRG-2026-0002`** | Maersk Line | Singapore $\rightarrow$ Rotterdam | Microcontrollers (`8542.31`) | **DELAYED BY WEATHER (+48h)**: Cyclone in Indian Ocean; high severity alert. |
| **`CRG-2026-0003`** | Evergreen Marine | Surabaya $\rightarrow$ Shanghai | Frozen Vanilla Beans (`0905.10`) | **CUSTOMS HOLD (+24h)**: Reefer container undergoing phytosanitary re-check. |
| **`CRG-2026-0004`** | MSC Line | Shanghai $\rightarrow$ Jakarta | Solar PV Modules (`8541.43`) | **DELIVERED**: Successfully discharged at Tanjung Priok with signed proof. |

---

## 🚀 Quick Start Installation

### 1. Requirements
- PHP 8.2 or higher
- Composer
- MySQL 8.0 (XAMPP / native)

### 2. Setup Database & Seed Reference Data
```powershell
# Navigate to the repository
cd C:\xampp\htdocs\cargotrace

# Run migrations and seed realistic maritime data
php artisan migrate:fresh --seed
```

### 3. Launch Development Server
```powershell
php artisan serve
```
Open your browser at: **`http://127.0.0.1:8000`**

---

## 🧪 Automated Testing Suite

The application includes comprehensive automated feature tests covering all requirements from Slides 06, 08, 13, and 16.

```powershell
php artisan test
```

### Test Coverage Highlights:
- ✅ `ShipmentAuthorizationTest`: Customer isolation, 403 Forbidden enforcement, and operator privileges.
- ✅ `ShipmentLifecycleTest`: State Machine sequential progression and rejection of illegal status skips.
- ✅ `EtaDelayTest`: Mathematical accuracy of delay durations and threshold classifications (LOW, MEDIUM, HIGH).
- ✅ `CarrierManagementTest`: Web & API carrier management authorization, registration, and status validation.

---

## 📡 REST API Endpoints (Slide 12 & 13)

| Method | Endpoint | Access | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/login` | Public | Authenticates credentials and returns a Bearer token |
| `GET` | `/api/v1/public/track/{tracking_number}` | Public | Public shipment telemetry and Open-Meteo satellite weather |
| `GET` | `/api/carriers` *(or `/api/v1/carriers`)* | Public | Retrieves active partner ocean carriers & fleets (Slide 12) |
| `POST` | `/api/carriers` *(or `/api/v1/carriers`)* | Operator/Admin | Registers a new maritime carrier into global registry (Slide 12) |
| `GET` | `/api/v1/auth/me` | Protected | Retrieves current authenticated profile |
| `POST` | `/api/v1/auth/logout` | Protected | Revokes active Sanctum API token |
| `GET` | `/api/v1/shipments` | Protected | Paginated list of shipments (strictly scoped by customer ownership) |
| `GET` | `/api/v1/shipments/{tracking_number}` | Protected | Complete container manifest, timeline, and exception audit logs |
| `POST` | `/api/v1/shipments/{tracking_number}/checkpoints` | Operator/Admin | Records a new journey checkpoint (auto-fetches satellite weather) |
| `POST` | `/api/v1/shipments/{tracking_number}/exceptions` | Operator/Admin | Logs operational disruption and recalculates ETA dynamically |

---

## 🌐 Live Deployment & Demonstration (Slide 24)

For live evaluation, examiners can access the active application locally or through a secure tunneled HTTPS endpoint:

```powershell
# 1. Start Laravel server
php artisan serve --port=8000

# 2. Expose secure public URL for external examiner devices
ngrok http 8000
```

---

## 🔮 Known Limitations & Future Work (Slide 18)

- **AIS Vessel Tracking**: Current prototype uses port-to-port waypoints; future releases will integrate live satellite AIS vessel transponder streams.
- **Automated Carrier EDI Webhooks**: Future iteration can ingest automated EDIFACT / ANSI X12 214 shipment status messages directly from shipping line mainframes.

---

## 📜 Attributions & Third-Party Libraries (Slide 18)

- [Laravel Framework](https://laravel.com) (v12.x) - Core application backbone & Eloquent ORM.
- [Leaflet.js](https://leafletjs.com) & [OpenStreetMap](https://www.openstreetmap.org) - Interactive nautical GIS maps.
- [Open-Meteo API](https://open-meteo.com) - Real-time global satellite weather telemetry.
- [Chart.js](https://www.chartjs.org) - High-performance responsive data visualizations.
- [Tailwind CSS](https://tailwindcss.com) - Modern utility-first layout styling.

---

## ⚖️ Academic License & Compliance

Developed for the **Web Programming 2 Final Examination (UAS)**. Designed strictly under the sanctioned curriculum boundaries:
- Individual assignment compliance (group scenarios skipped).
- No paid cloud billing APIs used (Free OpenStreetMap and Open-Meteo utilized).
- Standardized PSR-12 and Clean Architecture compliance.
