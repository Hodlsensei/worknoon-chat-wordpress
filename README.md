# Worknoon Chat WordPress Plugin

A WordPress plugin that integrates the Worknoon real-time chat system into any WordPress or WooCommerce site.

## 🚀 Technologies

| Tech | Purpose |
|------|---------|
| PHP / WordPress API | Plugin core |
| Custom Post Type | Chat session storage |
| WP REST API | Integration endpoints |
| Socket.IO (CDN) | Real-time messaging |
| WooCommerce hooks | Order/product context |

## ⚙️ Installation

1. Copy the `worknoon-chat` folder into `/wp-content/plugins/`
2. Go to **WordPress Admin → Plugins** and activate **Worknoon Chat**
3. Go to **Worknoon Chat → Settings**
4. Set your API URL (e.g. `https://your-backend.com/api`)
5. Set your Socket URL (e.g. `https://your-backend.com`)
6. Save settings

## 📋 Usage

### Shortcode
Add the chat widget to any page or post:
```
[worknoon_chat title="Chat with Support"]
```

With WooCommerce order context:
```
[worknoon_chat title="Order Support" order_id="123" product_id="456"]
```

### Floating Widget
Enable the floating chat button from **Settings → Floating Widget**.
It appears on every page of your site.

## 🔌 REST API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/wp-json/worknoon/v1/status` | Check API connection |
| POST | `/wp-json/worknoon/v1/session` | Create chat session |
| GET | `/wp-json/worknoon/v1/sessions` | Get user's sessions |
| GET | `/wp-json/worknoon/v1/proxy/conversations` | Proxy to chat API |

## 🏆 Features

- ✅ Custom Post Type: `wn_chat_session`
- ✅ Shortcode `[worknoon_chat]` with order/product context
- ✅ Floating chat widget on all pages
- ✅ REST API for frontend integration
- ✅ Admin settings page with live API status
- ✅ WooCommerce order sync via shortcode attributes
- ✅ Socket.IO real-time messaging in shortcode widget

## ⚠️ Challenges & Solutions

1. **WordPress + Socket.IO** — WordPress doesn't natively support WebSockets. The plugin loads Socket.IO from CDN and initializes it only when the shortcode or widget is present, avoiding unnecessary connections.

2. **Auth bridge** — The plugin passes the JWT token stored in localStorage (set by the React frontend) to authenticate Socket.IO and REST API calls, bridging WordPress sessions with the Node.js auth system.

3. **WooCommerce context** — Order and product IDs are passed as shortcode attributes and stored as post meta on `wn_chat_session`, allowing support agents to see order context in the Worknoon dashboard.

## 📹 Demo Video

[Watch on Loom / YouTube](#) ← *Add your link here*
