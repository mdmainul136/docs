import axios, { AxiosInstance } from 'axios';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

class ApiClient {
  private client: AxiosInstance;

  constructor() {
    this.client = axios.create({
      baseURL: API_URL,
      headers: {
        'Content-Type': 'application/json',
      },
    });

    // Add token to requests if available
    this.client.interceptors.request.use((config) => {
      if (typeof window !== 'undefined') {
        const token = localStorage.getItem('token');
        if (token) {
          config.headers.Authorization = `Bearer ${token}`;
        }
      }
      return config;
    });
  }

  // Products
  async getProducts(params?: any) {
    const response = await this.client.get('/products', { params });
    return response.data;
  }

  async getProduct(id: number) {
    const response = await this.client.get(`/products/${id}`);
    return response.data;
  }

  async createProduct(data: any) {
    const response = await this.client.post('/admin/products', data);
    return response.data;
  }

  async updateProduct(id: number, data: any) {
    const response = await this.client.put(`/admin/products/${id}`, data);
    return response.data;
  }

  async deleteProduct(id: number) {
    const response = await this.client.delete(`/admin/products/${id}`);
    return response.data;
  }

  // Categories
  async getCategories() {
    const response = await this.client.get('/categories');
    return response.data;
  }

  async getCategory(id: number) {
    const response = await this.client.get(`/categories/${id}`);
    return response.data;
  }

  async createCategory(data: any) {
    const response = await this.client.post('/admin/categories', data);
    return response.data;
  }

  async updateCategory(id: number, data: any) {
    const response = await this.client.put(`/admin/categories/${id}`, data);
    return response.data;
  }

  async deleteCategory(id: number) {
    const response = await this.client.delete(`/admin/categories/${id}`);
    return response.data;
  }

  // Orders
  async getOrders(params?: any) {
    const response = await this.client.get('/orders', { params });
    return response.data;
  }

  async getOrder(id: number) {
    const response = await this.client.get(`/orders/${id}`);
    return response.data;
  }

  async createOrder(data: any) {
    const response = await this.client.post('/orders', data);
    return response.data;
  }

  async updateOrder(id: number, data: any) {
    const response = await this.client.put(`/admin/orders/${id}`, data);
    return response.data;
  }

  // Customers
  async getCustomers(params?: any) {
    const response = await this.client.get('/admin/customers', { params });
    return response.data;
  }

  async getCustomer(id: number) {
    const response = await this.client.get(`/admin/customers/${id}`);
    return response.data;
  }

  // Authentication
  async customerRegister(data: any) {
    const response = await this.client.post('/auth/customer/register', data);
    return response.data;
  }

  async customerLogin(email: string, password: string) {
    const response = await this.client.post('/auth/customer/login', { email, password });
    return response.data;
  }

  async adminLogin(email: string, password: string) {
    const response = await this.client.post('/auth/admin/login', { email, password });
    return response.data;
  }

  async logout() {
    const response = await this.client.post('/auth/logout');
    return response.data;
  }

  async getMe() {
    const response = await this.client.get('/auth/me');
    return response.data;
  }
}

export const api = new ApiClient();
