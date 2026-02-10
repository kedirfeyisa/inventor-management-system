import Link from 'next/link';
import { Product } from '@/lib/api';

interface ProductCardProps {
  product: Product;
}

export default function ProductCard({ product }: ProductCardProps) {
  return (
    <div className="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
      <div className="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
        <svg className="w-20 h-20 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
      </div>
      <div className="p-4">
        <span className="inline-block bg-primary text-white text-xs px-2 py-1 rounded-full mb-2">
          {product.category.name}
        </span>
        <h3 className="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">
          {product.name}
        </h3>
        <p className="text-sm text-gray-600 mb-3 line-clamp-2">
          {product.description || 'No description available'}
        </p>
        <div className="flex justify-between items-center mb-3">
          <span className="text-2xl font-bold text-primary">
            Br {Number(product.price).toFixed(2)}
          </span>
          <span className="text-sm text-green-600 font-medium">
            {product.quantity} in stock
          </span>
        </div>
        <Link
          href={`/product/${product.id}`}
          className="block w-full bg-primary hover:bg-secondary text-white text-center py-2 rounded-md transition-colors duration-200"
        >
          View Details
        </Link>
      </div>
    </div>
  );
}
