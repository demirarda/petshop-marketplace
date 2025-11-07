/**
 * API Service - PetShop Marketplace
 * 
 * Tüm API çağrıları bu servis üzerinden yapılır.
 * Bearer token authentication destekler.
 */

import axios, { AxiosInstance, AxiosRequestConfig } from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

// API Base URL
const API_BASE_URL = __DEV__ 
  ? 'http://localhost:8000/api'  // Development
  : 'https://petshop.com/api';    // Production

// Storage keys
const STORAGE_KEYS = {
  AUTH_TOKEN: '@petshop:auth_token',
  USER_DATA: '@petshop:user_data',
};

class ApiService {
  private client: AxiosInstance;

  constructor() {
    this.client = axios.create({
      baseURL: API_BASE_URL,
      timeout: 10000,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    });

    // Request interceptor - token ekle
    this.client.interceptors.request.use(
      async (config) => {
        const token = await this.getToken();
        if (token) {
          config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
      },
      (error) => {
        return Promise.reject(error);
      }
    );

    // Response interceptor - error handling
    this.client.interceptors.response.use(
      (response) => response,
      async (error) => {
        if (error.response?.status === 401) {
          // Token geçersiz, logout yap
          await this.logout();
        }
        return Promise.reject(error);
      }
    );
  }

  // ===========================================
  // AUTH METHODS
  // ===========================================

  /**
   * Token'ı storage'dan al
   */
  async getToken(): Promise<string | null> {
    try {
      return await AsyncStorage.getItem(STORAGE_KEYS.AUTH_TOKEN);
    } catch (error) {
      console.error('Token getirme hatası:', error);
      return null;
    }
  }

  /**
   * Token'ı storage'a kaydet
   */
  async setToken(token: string): Promise<void> {
    try {
      await AsyncStorage.setItem(STORAGE_KEYS.AUTH_TOKEN, token);
    } catch (error) {
      console.error('Token kaydetme hatası:', error);
    }
  }

  /**
   * Kullanıcı verilerini kaydet
   */
  async setUserData(userData: any): Promise<void> {
    try {
      await AsyncStorage.setItem(STORAGE_KEYS.USER_DATA, JSON.stringify(userData));
    } catch (error) {
      console.error('User data kaydetme hatası:', error);
    }
  }

  /**
   * Kullanıcı verilerini al
   */
  async getUserData(): Promise<any | null> {
    try {
      const data = await AsyncStorage.getItem(STORAGE_KEYS.USER_DATA);
      return data ? JSON.parse(data) : null;
    } catch (error) {
      console.error('User data getirme hatası:', error);
      return null;
    }
  }

  /**
   * Logout - token ve user data'yı temizle
   */
  async logout(): Promise<void> {
    try {
      await AsyncStorage.multiRemove([STORAGE_KEYS.AUTH_TOKEN, STORAGE_KEYS.USER_DATA]);
    } catch (error) {
      console.error('Logout hatası:', error);
    }
  }

  /**
   * Giriş yap
   */
  async login(email: string, password: string): Promise<any> {
    try {
      const response = await this.client.post('/auth/login', {
        email,
        password,
      });

      if (response.data.success) {
        const { token, user } = response.data.data;
        await this.setToken(token);
        await this.setUserData(user);
        return { success: true, user };
      }

      throw new Error(response.data.message || 'Giriş başarısız');
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || error.message || 'Giriş başarısız',
      };
    }
  }

  /**
   * Kayıt ol
   */
  async register(userData: {
    name: string;
    email: string;
    password: string;
    phone: string;
    role?: string;
  }): Promise<any> {
    try {
      const response = await this.client.post('/auth/register', userData);

      if (response.data.success) {
        const { token, user } = response.data.data;
        await this.setToken(token);
        await this.setUserData(user);
        return { success: true, user };
      }

      throw new Error(response.data.message || 'Kayıt başarısız');
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || error.message || 'Kayıt başarısız',
      };
    }
  }

  /**
   * Me endpoint - current user bilgisi
   */
  async getMe(): Promise<any> {
    try {
      const response = await this.client.get('/auth/me');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // PRODUCTS METHODS
  // ===========================================

  /**
   * Ürünleri listele
   */
  async getProducts(params?: {
    page?: number;
    limit?: number;
    category?: number;
    brand?: number;
    search?: string;
    min_price?: number;
    max_price?: number;
    sort?: string;
  }): Promise<any> {
    try {
      const response = await this.client.get('/products', { params });
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Ürün detayı
   */
  async getProductDetail(id: number): Promise<any> {
    try {
      const response = await this.client.get(`/products/${id}`);
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Kategorileri listele
   */
  async getCategories(): Promise<any> {
    try {
      const response = await this.client.get('/categories');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Markaları listele
   */
  async getBrands(): Promise<any> {
    try {
      const response = await this.client.get('/brands');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // CART METHODS
  // ===========================================

  /**
   * Sepeti getir
   */
  async getCart(): Promise<any> {
    try {
      const response = await this.client.get('/cart');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Sepete ürün ekle
   */
  async addToCart(productId: number, quantity: number): Promise<any> {
    try {
      const response = await this.client.post('/cart/add', {
        product_id: productId,
        quantity,
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Sepetten ürün çıkar
   */
  async removeFromCart(itemId: number): Promise<any> {
    try {
      const response = await this.client.delete('/cart/remove', {
        data: { item_id: itemId },
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Sepeti temizle
   */
  async clearCart(): Promise<any> {
    try {
      const response = await this.client.delete('/cart/clear');
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // ORDERS METHODS
  // ===========================================

  /**
   * Siparişleri listele
   */
  async getOrders(): Promise<any> {
    try {
      const response = await this.client.get('/orders');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Sipariş detayı
   */
  async getOrderDetail(id: number): Promise<any> {
    try {
      const response = await this.client.get(`/orders/${id}`);
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Sipariş oluştur
   */
  async createOrder(orderData: {
    shipping_address: any;
    payment_method: string;
    notes?: string;
  }): Promise<any> {
    try {
      const response = await this.client.post('/orders/create', orderData);
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // APPOINTMENTS METHODS
  // ===========================================

  /**
   * Veterinerleri listele
   */
  async getVets(params?: {
    page?: number;
    limit?: number;
    city?: string;
    service?: string;
  }): Promise<any> {
    try {
      const response = await this.client.get('/api/vets', { params });
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Randevuları listele
   */
  async getUserAppointments(): Promise<any> {
    try {
      const response = await this.client.get('/api/appointments/user');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Randevu oluştur
   */
  async bookAppointment(appointmentData: {
    vet_id: number;
    appointment_date: string;
    start_time: string;
    pet_name: string;
    service_type: string;
    pet_type?: string;
    end_time?: string;
    notes?: string;
  }): Promise<any> {
    try {
      const response = await this.client.post('/api/appointments/book', appointmentData);
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Randevu iptal et
   */
  async cancelAppointment(id: number): Promise<any> {
    try {
      const response = await this.client.put(`/api/appointments/${id}/cancel`);
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // LOST PETS METHODS
  // ===========================================

  /**
   * Kayıp petleri listele
   */
  async getLostPets(params?: {
    page?: number;
    limit?: number;
    status?: string;
    pet_type?: string;
    city?: string;
  }): Promise<any> {
    try {
      const response = await this.client.get('/api/lost-pets', { params });
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Kayıp pet detayı
   */
  async getLostPetDetail(id: number): Promise<any> {
    try {
      const response = await this.client.get(`/api/lost-pets/${id}`);
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Kayıp pet ilanı oluştur
   */
  async createLostPet(data: {
    pet_name: string;
    pet_type: string;
    breed?: string;
    color?: string;
    age?: number;
    description: string;
    last_seen_location: string;
    last_seen_date: string;
    city?: string;
    district?: string;
    reward_amount?: number;
    contact_phone?: string;
  }): Promise<any> {
    try {
      const response = await this.client.post('/api/lost-pets/create', data);
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // BREEDING METHODS
  // ===========================================

  /**
   * Çiftleştirme ilanlarını listele
   */
  async getBreedingPosts(params?: {
    page?: number;
    limit?: number;
    pet_type?: string;
    gender?: string;
    city?: string;
  }): Promise<any> {
    try {
      const response = await this.client.get('/api/breeding', { params });
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Çiftleştirme ilanı detayı
   */
  async getBreedingDetail(id: number): Promise<any> {
    try {
      const response = await this.client.get(`/api/breeding/${id}`);
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Çiftleştirme ilanı oluştur
   */
  async createBreedingPost(data: {
    pet_name: string;
    pet_type: string;
    breed: string;
    gender: string;
    age?: number;
    weight?: number;
    color?: string;
    description: string;
    city?: string;
    district?: string;
    price_type?: string;
    price?: number;
    contact_phone?: string;
  }): Promise<any> {
    try {
      const response = await this.client.post('/api/breeding/create', data);
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // FAVORITES METHODS
  // ===========================================

  /**
   * Favorileri getir
   */
  async getFavorites(): Promise<any> {
    try {
      const response = await this.client.get('/favorites');
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Favorilere ekle
   */
  async addFavorite(productId: number): Promise<any> {
    try {
      const response = await this.client.post('/favorites/add', {
        product_id: productId,
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Favorilerden çıkar
   */
  async removeFavorite(productId: number): Promise<any> {
    try {
      const response = await this.client.delete('/favorites/remove', {
        data: { product_id: productId },
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  // ===========================================
  // NOTIFICATIONS METHODS
  // ===========================================

  /**
   * Bildirimleri getir
   */
  async getNotifications(params?: {
    page?: number;
    limit?: number;
  }): Promise<any> {
    try {
      const response = await this.client.get('/notifications', { params });
      return response.data.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Bildirimi okundu işaretle
   */
  async markNotificationRead(notificationId: number): Promise<any> {
    try {
      const response = await this.client.put('/notifications/read', {
        notification_id: notificationId,
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Tüm bildirimleri okundu işaretle
   */
  async markAllNotificationsRead(): Promise<any> {
    try {
      const response = await this.client.put('/notifications/read-all');
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }

  /**
   * Push token kaydet
   */
  async registerPushToken(token: string, platform: string): Promise<any> {
    try {
      const response = await this.client.post('/notifications/register-token', {
        push_token: token,
        platform,
      });
      return response.data;
    } catch (error: any) {
      throw error;
    }
  }
}

// Singleton instance
export default new ApiService();

