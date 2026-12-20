export type CategorySlug = 
  | "all"
  | "signature-kopi-matcha"
  | "manual-brew-roastery"
  | "hidangan-utama"
  | "artisan-pastry";

export type FulfillmentType = "dine-in" | "take-away" | "delivery";

export interface ModifierOption {
  id: string;
  name: string;
  priceDelta: number;
}

export interface Product {
  id: string;
  slug: string;
  name: string;
  tagline?: string;
  description: string;
  basePrice: number;
  category: CategorySlug;
  categoryName: string;
  imageUrl: string;
  gallery: string[];
  origin?: string;
  roastLevel?: string;
  tastingNotes: string[];
  isCustomizableDrink: boolean;
  isGrindableBean: boolean;
  isFeatured: boolean;
  rating: number;
  reviewCount: number;
  totalSold: number;
  prepTimeMinutes: number;
  tags?: string[];
}

export interface SelectedCustomizations {
  size: "Regular" | "Large (+Upsize)";
  grind?: "Biji Utuh (Whole Bean)" | "Giling Kasar (Cold Brew/Press)" | "Giling Sedang (V60/Drip)" | "Giling Halus (Espresso)";
  milk?: "Fresh Milk Full Cream" | "Oat Milk Premium (+Rp 6.000)";
  ice?: "Normal Ice" | "Less Ice" | "No Ice";
  sweetness?: "Normal Aren (100%)" | "Less Sweet (50%)" | "No Sugar";
  customerNotes?: string;
}

export interface CartItem {
  id: string; // unique cart line id
  productId: string;
  product: Product;
  quantity: number;
  customizations: SelectedCustomizations;
  unitPrice: number;
  totalPrice: number;
}

export interface TableItem {
  id: string;
  code: string;
  area: "Indoor Utama" | "Semi-Outdoor" | "Garden Area" | "VIP Meeting";
  capacity: number;
  status: "tersedia" | "terisi" | "direservasi";
}

export interface DeliveryZone {
  id: string;
  name: string;
  rangeKm: string;
  fee: number;
  estimatedMinutes: number;
}

export interface Voucher {
  code: string;
  title: string;
  discountType: "percentage" | "fixed";
  discountValue: number;
  minPurchase: number;
  description: string;
}

export type OrderStatus = 
  | "menunggu_pembayaran"
  | "dikonfirmasi"
  | "diproses_barista"
  | "siap_saji"
  | "selesai";

export interface ActiveOrder {
  id: string;
  orderCode: string;
  createdAt: string;
  fulfillmentType: FulfillmentType;
  tableNumber?: string;
  pickupTime?: string;
  deliveryAddress?: string;
  customerName: string;
  customerPhone: string;
  items: CartItem[];
  subtotal: number;
  discount: number;
  deliveryFee: number;
  total: number;
  paymentMethod: "qris" | "bca_va" | "mandiri_va" | "kasir";
  paymentStatus: "unpaid" | "paid";
  orderStatus: OrderStatus;
  estimatedReadyTime: string;
}
