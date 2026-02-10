import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Online Store - Inventory System",
  description: "Shop amazing products from our inventory",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <body className="antialiased">
        {children}
      </body>
    </html>
  );
}
