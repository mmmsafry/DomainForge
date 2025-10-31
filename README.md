# 🏗️ DomainForge

**DomainForge** is a scalable PHP project template built on **Domain-Driven Design (DDD)** and **CQRS**, powered by the **Slim Framework** and **PHP-DI**.

This starter kit provides a clean architecture foundation for building **large enterprise systems**, **modular ERPs**, and **microservice-ready applications** — without framework-driven business logic.

---

## ✅ Key Features

| Feature | Benefit |
|--------|--------|
Domain-Driven Design | Clean business logic separation  
CQRS Architecture | Separate write/read use cases  
Clean Architecture | Decoupled layers for maintainability  
Dependency Injection (PHP-DI) | Testable, scalable components  
Slim Framework | Lightweight, fast, microservice-friendly  
Bounded Context Ready | Perfect for ERP-style modules  
Hexagonal Ports & Adapters | Swap persistence & delivery layers  
PHPUnit support | TDD-friendly  
Future-ready | Event bus, module scaffolding, tooling coming soon  

---

## 📂 Project Structure

```bash
app/
├─ Application/ # Commands, Queries, Handlers (CQRS)
├─ Domain/ # Entities, ValueObjects, Domain Services, Repos
├─ Infrastructure/ # DB, External APIs, Logging, DI Container
├─ Interfaces/ # HTTP Routes, Controllers, CLI
└─ Shared/ # Exceptions, Traits, Utils
bootstrap/ # App bootstrap + DI container
config/ # App config + env wiring
public/ # index.php entry point
tests/ # PHPUnit tests
```


---

## 🚀 Getting Started

### 1️⃣ Install

```bash
git clone https://github.com/YOUR_USERNAME/domainforge.git
cd domainforge
composer install
cp .env.example .env
```

### 2️⃣ Run App
```bash
composer start

http://localhost:8080
```

## Architecture Overview
```bash
Infrastructure ⇄ Application ⇄ Domain
        ↑             ↑
      Interfaces (HTTP / CLI)
```

### 📌 Example Endpoint
```bash 
GET /users/1
```

### 🧪 Testing

```bash 
composer test
```