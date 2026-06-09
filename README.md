# NexusEngine 🚀

A high-performance, polyglot microservice architecture demonstrating modern web development practices. Built to showcase full-stack engineering capabilities.

## 🏗️ Architecture Overview

NexusEngine combines the rapid development of Laravel with the raw execution speed of Golang, wrapped in a premium, highly interactive frontend.

- **Frontend**: Vue.js 3 + Tailwind CSS v3 (featuring custom glassmorphism and Inspira UI-style animations)
- **Backend Framework**: Laravel 11 (PHP 8.3)
- **Search Microservice**: Golang (net/http + go-sql-driver)
- **Database**: MySQL
- **Caching Layer**: Database / Redis
- **Build Tool**: Vite

## ✨ Features

- **Microservice Search**: A standalone Golang service runs on port 8080, connecting directly to MySQL to deliver lightning-fast product filtering, completely bypassing the Laravel ORM for maximum throughput.
- **Debounced Instant Search**: The Vue frontend automatically debounces user input and queries the Go microservice, re-rendering the DOM instantly without page reloads.
- **Premium Aesthetics**: Built with Tailwind CSS, the UI features custom CSS keyframe animations, glowing gradient orbs, staggered grid entrances, and dynamic hover states.
- **Factory-Seeded Data**: The MySQL database is populated with 100 realistic dummy products using Laravel Eloquent Factories.

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- Golang 1.20+
- MySQL Server

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/nexus-engine.git
   cd nexus-engine
   ```

2. **Install Backend Dependencies (Laravel)**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure Database**
   Update your `.env` file with your MySQL credentials, then run:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Install Frontend Dependencies (Vue & Tailwind)**
   ```bash
   npm install
   npm run build
   ```

5. **Start the Golang Microservice**
   ```bash
   cd search-service
   go mod tidy
   go run main.go
   ```

6. **Run the Laravel Server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to interact with the NexusEngine!

## 👨‍💻 Author
**Faiyaz Bin Yousuf**
- B.Sc. Computer Science & Engineering, BRAC University
- Specialized in LLM adaptation and High-Performance Backend Architectures.
