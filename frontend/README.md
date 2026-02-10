# Inventory System - Next.js Frontend

This is the frontend application for the Inventory Management System, built with Next.js 15, TypeScript, and Tailwind CSS.

## Prerequisites

- Node.js 18+ installed
- Laravel backend running on http://localhost:8000

## Installation

```bash
# Install dependencies
npm install

# Run development server
npm run dev
```

The application will be available at http://localhost:3000

## Features

- Browse products
- View product details
- Filter by categories
- Responsive design
- Connected to Laravel API backend

## API Configuration

The API URL is configured in `.env.local`:
```
NEXT_PUBLIC_API_URL=http://localhost:8000/api/v1
```

## Project Structure

```
frontend/
├── app/                    # Next.js app directory
│   ├── page.tsx           # Home page
│   ├── shop/              # Shop page
│   └── product/[id]/      # Product detail page
├── components/            # React components
│   ├── Navbar.tsx
│   └── ProductCard.tsx
├── lib/                   # Utilities
│   └── api.ts            # API functions
└── public/               # Static files
```

## Available Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm start` - Start production server
- `npm run lint` - Run ESLint

## Backend Integration

This frontend connects to the Laravel backend API at:
- Products: `/api/v1/products`
- Categories: `/api/v1/categories`
- Product Details: `/api/v1/products/{id}`

Make sure the Laravel backend is running before starting the frontend.
