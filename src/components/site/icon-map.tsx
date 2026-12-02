"use client";

/**
 * Maps icon names stored in the database content (strings) to Lucide icons.
 * Mirrors how a WordPress theme maps ACF select fields to icon partials.
 */
import {
  Code2,
  Globe,
  ShoppingCart,
  Smartphone,
  LayoutDashboard,
  Server,
  MessageCircle,
  Clock,
  FileText,
  PenTool,
  Rocket,
  Zap,
  ShieldCheck,
  Gauge,
  Headset,
  Lock,
  Tag,
  Trophy,
  TrendingUp,
  Users,
  Crown,
  Award,
  CreditCard,
  Cloud,
  BarChart3,
  Mail,
  Phone,
  MapPin,
  Check,
  Palette,
  Facebook,
  Instagram,
  Dribbble,
  Linkedin,
  Youtube,
  MessageSquare,
  ArrowRight,
  type LucideIcon,
} from "lucide-react";

const ICONS: Record<string, LucideIcon> = {
  code: Code2,
  globe: Globe,
  cart: ShoppingCart,
  smartphone: Smartphone,
  dashboard: LayoutDashboard,
  server: Server,
  message: MessageCircle,
  clock: Clock,
  file: FileText,
  pen: PenTool,
  palette: Palette,
  rocket: Rocket,
  zap: Zap,
  shield: ShieldCheck,
  gauge: Gauge,
  headset: Headset,
  lock: Lock,
  tag: Tag,
  trophy: Trophy,
  trending: TrendingUp,
  users: Users,
  crown: Crown,
  award: Award,
  card: CreditCard,
  cloud: Cloud,
  chart: BarChart3,
  mail: Mail,
  phone: Phone,
  pin: MapPin,
  check: Check,
  facebook: Facebook,
  instagram: Instagram,
  dribbble: Dribbble,
  linkedin: Linkedin,
  youtube: Youtube,
  whatsapp: MessageSquare,
  arrow: ArrowRight,
};

export function SiteIcon({
  name,
  className,
  strokeWidth = 2,
}: {
  name: string;
  className?: string;
  strokeWidth?: number;
}) {
  const Icon = ICONS[name] ?? Check;
  return <Icon className={className} strokeWidth={strokeWidth} aria-hidden="true" />;
}
