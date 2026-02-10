import axios from 'axios';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api/v1';

const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

export interface Product {
  id: number;
  name: string;
  sku: string;
  description: string;
  category_id: number;
  price: number;
  quantity: number;
  min_stock: number;
  category: Category;
  created_at: string;
  updated_at: string;
}

export interface Category {
  id: number;
  name: string;
  description: string;
  products_count?: number;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

// API Functions
export const getProducts = async (page = 1): Promise<PaginatedResponse<Product>> => {
  const response = await api.get(`/products?page=${page}`);
  return response.data;
};

export const getProduct = async (id: number) => {
  const response = await api.get(`/products/${id}`);
  return response.data;
};

export const getCategories = async (): Promise<Category[]> => {
  const response = await api.get('/categories');
  return response.data;
};

export const getProductsByCategory = async (categoryId: number, page = 1): Promise<PaginatedResponse<Product>> => {
  const response = await api.get(`/products/category/${categoryId}?page=${page}`);
  return response.data;
};

export const searchProducts = async (query: string): Promise<PaginatedResponse<Product>> => {
  const response = await api.get(`/products/search/${query}`);
  return response.data;
};

export default api;
