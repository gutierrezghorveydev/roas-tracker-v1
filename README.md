# 🚀 AdAnalytics Elite 2026

> **The Intelligent Performance Marketing Suite** > A high-performance analytics engine designed for digital marketing agencies to track **ROAS**, **CPA**, and **Revenue** with professional-grade data integrity. Built with **Laravel 12**, focusing on scalability, security, and AI-driven insights.

---

## 🛡️ Current State: Phase 4 (AI Integration & Global Readiness)

We have evolved from a basic MVP to a **Senior-level architecture**. The system now features a bulletproof ingestion engine and an **AI Strategic Consultant** that transforms raw data into executive decisions.

---

## 🌟 Key Features (Implemented)

* **🧠 AI Strategic Consultant** Real-time analysis powered by **Google Gemini 2.0 Flash**. Features a custom-built reactive UI with **Alpine.js** (orbit effects, typing simulations, and focus states).

* **🌐 Global Ready (i18n)** Full Internationalization support (**English/Spanish**) using a high-performance **Flat-Key JSON architecture** for seamless language switching.

* **🔒 Safe Ingestion** **SHA-256 file fingerprinting** to prevent duplicate data (**Idempotency**).

* **⚛️ Atomic Operations** Database Transactions ensure **100% consistency** during CSV parsing.

* **📊 Smart Dashboard** ViewModel-driven UI with automatic "Empty State" and modular partials.

* **💰 Financial Precision** `DECIMAL(15,2)` storage for accurate currency calculations.

---

## 🛠️ Tech Stack (God Tier 2026)

| Layer          | Technology                                     |
|----------------|-----------------------------------------------|
| **Core** | Laravel 12.x (PHP 8.5+)                       |
| **AI Engine** | Google Gemini 2.0 Flash API (Multi-model ready) |
| **Frontend** | Alpine.js + Tailwind CSS + Blade Partials     |
| **Architecture**| Service Layer + ViewModels + Flat-Key i18n    |
| **Database** | UUID v7 (Ordered & Scalable) + SHA-256 Hashing |
| **Environment**| Laravel Sail (Docker: MySQL, Redis)           |

---

## 📐 Architecture Overview

```mermaid
graph TD
    %% Diagram: Enhanced Flow with AI & i18n
    A[CSV Data Source] --> B[Ingestion Service]
    B --> C[(MySQL - UUID v7)]
    C --> D[ViewModel Layer]
    D --> E[Blade UI + i18n Translator]
    E --> F[AI Strategic Consultant]
    F -- Request Context --> G[Gemini 2.0 Engine]
    G -- Streaming Result --> E
```


## ⚙️ Configuration & Environment
To enable the AI Strategic Consultant, you must configure your .env file with a valid API Key from Google AI Studio.

* **AI Service Setup**

```text
GEMINI_API_KEY=your_api_key_here
GEMINI_MODEL=gemini-2.0-flash
```

* **Localization**
```text
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
```

## 🧠 Technical Highlights for Recruiters
- UX of Generative AI (The "Thinking" Interface)
Developed a high-end AI interface that manages complex states (idle, processing, writing, completed). To improve User Retention, I implemented an orbital physics animation and a pulsing terminal cursor, providing visual feedback that mimics a "thinking" process—crucial for long-running LLM inferences.

- Localization at Scale (i18n Performance)
Solved the common "nested key" performance bottleneck in Laravel by implementing a Flat-Key JSON structure. This approach prevents runtime overhead from deep object parsing and eliminates 500 errors during heavy concurrent localization requests.

- Data Integrity & Idempotency
To guarantee financial accuracy, I implemented SHA-256 file fingerprinting. This ensures that even if a user uploads the same report multiple times, the system prevents data duplication at the service level, maintaining a single source of truth.

## 🛤️ Roadmap & Progress
[x] Phase 1: Basic MVP – Blade + CSV parsing + basic math.

[x] Phase 2: Authentication – Multi-user support with Breeze.

[x] Phase 3: Senior Hardening – Idempotency, UUIDv7, and ViewModels.

[x] Phase 4: AI & Global UI (Current) – Gemini 2.0 integration, Alpine.js reactive states, and full i18n.

## 🚀 Installation (with Laravel Sail)
- Clone & Setup

```bash
git clone https://github.com/gutierrezghorveydev/roas-tracker-v1.git
cd adanalytics-elite
cp .env.example .env
```
- Launch Environment
```bash
./vendor/bin/sail up -d
./vendor/bin/sail composer install
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
```
