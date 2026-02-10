'use client';

import Link from 'next/link';
import { useState } from 'react';

export default function Navbar() {
  const [isOpen, setIsOpen] = useState(false);

  return (
    <nav className="bg-gradient-to-r from-primary to-secondary shadow-lg">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between h-16">
          <div className="flex items-center">
            <Link href="/" className="flex items-center text-white text-xl font-bold">
              <svg className="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
              Online Store
            </Link>
          </div>

          {/* Desktop Menu */}
          <div className="hidden md:flex items-center space-x-4">
            <Link href="/" className="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
              Home
            </Link>
            <Link href="/shop" className="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
              Shop
            </Link>
            <Link href="/categories" className="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
              Categories
            </Link>
            <a href="http://localhost:8000/admin" target="_blank" rel="noopener noreferrer" className="bg-white text-primary hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-medium">
              Admin Panel
            </a>
          </div>

          {/* Mobile menu button */}
          <div className="md:hidden flex items-center">
            <button
              onClick={() => setIsOpen(!isOpen)}
              className="text-white hover:text-gray-200 focus:outline-none"
            >
              <svg className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                {isOpen ? (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                ) : (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                )}
              </svg>
            </button>
          </div>
        </div>
      </div>

      {/* Mobile Menu */}
      {isOpen && (
        <div className="md:hidden">
          <div className="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <Link href="/" className="text-white hover:bg-primary-dark block px-3 py-2 rounded-md text-base font-medium">
              Home
            </Link>
            <Link href="/shop" className="text-white hover:bg-primary-dark block px-3 py-2 rounded-md text-base font-medium">
              Shop
            </Link>
            <Link href="/categories" className="text-white hover:bg-primary-dark block px-3 py-2 rounded-md text-base font-medium">
              Categories
            </Link>
            <a href="http://localhost:8000/admin" target="_blank" rel="noopener noreferrer" className="text-white hover:bg-primary-dark block px-3 py-2 rounded-md text-base font-medium">
              Admin Panel
            </a>
          </div>
        </div>
      )}
    </nav>
  );
}
