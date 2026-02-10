'use client';

import { useEffect, useState } from 'react';
import { useParams } from 'next/navigation';
import Link from 'next/link';
import Navbar from '@/components/Navbar';
import ProductCard from '@/components/ProductCard';
import { Product, Category } from '@/lib/api';
import axios from 'axios';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api/v1';

export default function CategoryPage() {
  const params = useParams();
  const [products, setProducts] = useState<Product[]>([]);
  const [category, setCategory] = useState<Category | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchCategoryProducts = async () => {
      try {
        // Fetch all categories to get the category name
        const categoriesResponse = await axios.get(`${API_URL}/categories`);
        const categories = categoriesResponse.data;
        const currentCategory = categories.find((cat: Category) => cat.id === Number(params.id));
        setCategory(currentCategory || null);

        // Fetch all products and filter by category
        const productsResponse = await axios.get(`${API_URL}/products`);
        const allProducts = productsResponse.data.data;
        const filteredProducts = allProducts.filter((product: Product) => product.category_id === Number(params.id));
        setProducts(filteredProducts);
      } catch (error) {
        console.error('Error fetching category products:', error);
      } finally {
        setLoading(false);
      }
    };

    if (params.id) {
      fetchCategoryProducts();
    }
  }, [params.id]);

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50">
        <Navbar />
        <div className="text-center py-12">
          <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
          <p className="mt-4 text-gray-600">Loading products...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <Navbar />
      
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Breadcrumb */}
        <nav className="text-sm mb-8">
          <Link href="/" className="text-primary hover:underline">Home</Link>
          <span className="mx-2">/</span>
          <Link href="/categories" className="text-primary hover:underline">Categories</Link>
          <span className="mx-2">/</span>
          <span className="text-gray-600">{category?.name || 'Category'}</span>
        </nav>

        {/* Category Header */}
        <div className="mb-8">
          <h1 className="text-4xl font-bold text-gray-800 mb-2">
            {category?.name || 'Category'}
          </h1>
          {category?.description && (
            <p className="text-gray-600 text-lg">{category.description}</p>
          )}
          <p className="text-gray-500 mt-2">{products.length} products found</p>
        </div>

        {/* Products Grid */}
        {products.length > 0 ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {products.map((product) => (
              <ProductCard key={product.id} product={product} />
            ))}
          </div>
        ) : (
          <div className="text-center py-12">
            <svg className="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <h3 className="mt-4 text-xl font-semibold text-gray-800">No products in this category</h3>
            <p className="mt-2 text-gray-600">Check back later for new products!</p>
            <Link
              href="/shop"
              className="mt-6 inline-block bg-primary hover:bg-secondary text-white px-6 py-3 rounded-lg transition-colors"
            >
              Browse All Products
            </Link>
          </div>
        )}
      </div>
    </div>
  );
}
