export interface Role {
  id: number
  name: string
  guard_name: string
}

export interface Permission {
  id: number
  name: string
  guard_name: string
}

export interface User {
  id: number
  name: string
  email: string
  phone?: string | null
  role?: string
  is_active: boolean
  roles?: Role[]
  permissions?: Permission[]
  created_at?: string
  updated_at?: string
}

export interface Category {
  id: number
  name: string
  slug: string
  description?: string | null
  image?: string | null
  is_active?: boolean
  parent_id?: number | null
  children?: Category[]
  products_count?: number
  created_at?: string
  updated_at?: string
}

export interface Brand {
  id: number
  name: string
  slug: string
  logo?: string | null
  is_active?: boolean
  created_at?: string
  updated_at?: string
}

export interface ProductImage {
  id: number
  product_id: number
  image_path: string
  is_primary?: boolean
  sort_order?: number
}

export interface ProductVariant {
  id: number
  product_id: number
  name: string
  sku?: string
  price: number
  stock_quantity: number
  attributes?: Record<string, string>
}

export interface Product {
  id: number
  name: string
  slug: string
  sku: string
  description?: string | null
  short_description?: string | null
  price: number
  sale_price?: number | null
  stock_quantity: number
  category_id?: number | null
  brand_id?: number | null
  category?: Category | null
  brand?: Brand | null
  images?: ProductImage[]
  variants?: ProductVariant[]
  is_active: boolean
  is_featured?: boolean
  status?: string
  average_rating?: number
  reviews_count?: number
  created_at?: string
  updated_at?: string
}

export interface OrderItem {
  id: number
  order_id: number
  product_id: number
  product_variant_id?: number | null
  product_name?: string
  product?: Product | null
  quantity: number
  price: number
  total?: number
}

export interface Payment {
  id: number
  order_id: number
  order?: Order | null
  amount: number
  method?: string
  reference?: string | null
  status: string
  verified_at?: string | null
  verified_by?: number | null
  created_at?: string
  updated_at?: string
}

export interface Order {
  id: number
  order_number?: string
  user_id?: number | null
  user?: User | null
  status: string
  payment_status?: string
  subtotal?: number
  tax?: number
  shipping_fee?: number
  total: number
  shipping_address?: string | null
  shipping_city?: string | null
  phone?: string | null
  notes?: string | null
  items?: OrderItem[]
  payment?: Payment | null
  created_at?: string
  updated_at?: string
}

export interface CartItem {
  id: number
  cart_id?: number
  product_id: number
  product_variant_id?: number | null
  product?: Product | null
  quantity: number
  price: number
}

export interface Cart {
  id?: number
  user_id?: number | null
  session_id?: string | null
  items: CartItem[]
}

export interface InventoryMovement {
  id: number
  product_id: number
  product?: Product | null
  type: 'in' | 'out' | 'adjustment' | string
  quantity: number
  previous_stock?: number
  new_stock?: number
  reason?: string | null
  user_id?: number | null
  user?: User | null
  created_at?: string
}

export interface Paginated<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
  from?: number | null
  to?: number | null
  next_page_url?: string | null
  prev_page_url?: string | null
}

export interface ApiResponse<T> {
  message?: string
  data: T
}

export interface LoginCredentials {
  email: string
  password: string
}

export interface RegisterData {
  name: string
  email: string
  phone?: string
  password: string
  password_confirmation: string
}
