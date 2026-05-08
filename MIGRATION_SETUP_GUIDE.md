# 🚀 Setup Guide - Node.js + React Migration

This guide will help you set up the new Node.js/Express backend with React frontend.

## Project Structure

```
delivery-tracking-system/
├── backend/              # Express.js + MongoDB
│   ├── src/
│   │   ├── controllers/  # Business logic
│   │   ├── models/       # MongoDB schemas
│   │   ├── routes/       # API endpoints
│   │   ├── middleware/   # Auth, validation, error handling
│   │   ├── utils/        # Logger, database, validation
│   │   └── server.js     # Main entry point
│   ├── package.json
│   ├── .env.example
│   └── .gitignore
│
├── frontend/             # React app
│   ├── public/
│   ├── src/
│   │   ├── api/          # API service layer
│   │   ├── components/   # Reusable components
│   │   ├── pages/        # Page components
│   │   ├── context/      # React context (auth)
│   │   ├── App.js
│   │   └── index.js
│   ├── package.json
│   ├── .env.example
│   └── .gitignore
│
└── docs/                 # Documentation
```

## Prerequisites

- **Node.js** (v16+)
- **npm** or **yarn**
- **MongoDB** (local or MongoDB Atlas cloud)
- **Git** (optional)

## Backend Setup

### 1. Install Dependencies

```bash
cd backend
npm install
```

### 2. Configure Environment Variables

```bash
# Copy the example file
cp .env.example .env

# Edit .env with your settings
```

**Example .env:**

```
# Local MongoDB
MONGODB_URI=mongodb://localhost:27017/delivery_tracking

# Or MongoDB Atlas
# MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/delivery_tracking

PORT=5000
NODE_ENV=development
JWT_SECRET=your_super_secret_jwt_key_change_this_in_production
JWT_EXPIRE=7d
BCRYPT_ROUNDS=10
CLIENT_URL=http://localhost:3000
LOG_LEVEL=debug
```

### 3. Start MongoDB

**Local MongoDB:**

```bash
# On Windows (if MongoDB is installed)
mongod

# Or using Homebrew (macOS)
brew services start mongodb-community
```

**MongoDB Atlas (Cloud):**

- Create account at https://www.mongodb.com/cloud/atlas
- Create a cluster and get your connection string
- Use it in `.env`

### 4. Run the Backend

```bash
# Development mode (with auto-reload)
npm run dev

# Production mode
npm start
```

Expected output:

```
Server started on port 5000
Environment: development
MongoDB connected: localhost
```

### 5. Test the Backend

Visit `http://localhost:5000/api/health` in your browser. You should see:

```json
{
  "success": true,
  "message": "Server is running",
  "timestamp": "2024-01-15T10:30:00.000Z"
}
```

## Frontend Setup

### 1. Install Dependencies

```bash
cd frontend
npm install
```

### 2. Configure Environment Variables

```bash
# Copy the example file
cp .env.example .env

# Usually you don't need to change anything if backend is on localhost:5000
```

**Example .env:**

```
REACT_APP_API_URL=http://localhost:5000/api
```

### 3. Start the Development Server

```bash
npm start
```

The app will open at `http://localhost:3000`

## API Documentation

### Authentication Endpoints

| Method | Endpoint             | Description                  |
| ------ | -------------------- | ---------------------------- |
| POST   | `/api/auth/register` | Register new user            |
| POST   | `/api/auth/login`    | Login user                   |
| GET    | `/api/auth/me`       | Get current user (protected) |

### Delivery Endpoints

| Method | Endpoint                                | Description                        |
| ------ | --------------------------------------- | ---------------------------------- |
| GET    | `/api/deliveries/track/:trackingNumber` | Track delivery (public)            |
| GET    | `/api/deliveries`                       | Get all deliveries (protected)     |
| POST   | `/api/deliveries`                       | Create delivery (protected)        |
| GET    | `/api/deliveries/:id`                   | Get delivery by ID (protected)     |
| PUT    | `/api/deliveries/:id`                   | Update delivery (protected)        |
| PATCH  | `/api/deliveries/:id/status`            | Update delivery status (protected) |
| DELETE | `/api/deliveries/:id`                   | Delete delivery (protected)        |

### Customer Endpoints

| Method | Endpoint             | Description                    |
| ------ | -------------------- | ------------------------------ |
| GET    | `/api/customers`     | Get all customers (protected)  |
| POST   | `/api/customers`     | Create customer (protected)    |
| GET    | `/api/customers/:id` | Get customer by ID (protected) |
| PUT    | `/api/customers/:id` | Update customer (protected)    |
| DELETE | `/api/customers/:id` | Delete customer (protected)    |

### Tracking Endpoints

| Method | Endpoint                    | Description                      |
| ------ | --------------------------- | -------------------------------- |
| GET    | `/api/tracking/:deliveryId` | Get tracking history (public)    |
| POST   | `/api/tracking`             | Add tracking history (protected) |

## Example API Requests

### Login

```bash
curl -X POST http://localhost:5000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "username": "admin",
    "password": "admin123"
  }'
```

Response:

```json
{
  "success": true,
  "message": "Login successful",
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": "507f1f77bcf86cd799439011",
    "username": "admin",
    "email": "admin@delivery.com",
    "full_name": "System Administrator",
    "role": "admin"
  }
}
```

### Track Delivery (No Auth Required)

```bash
curl http://localhost:5000/api/deliveries/track/TRK1000001
```

Response:

```json
{
  "success": true,
  "data": {
    "_id": "507f1f77bcf86cd799439011",
    "tracking_number": "TRK1000001",
    "status": "in_transit",
    "current_location": "Distribution Center - Newark, NJ",
    "recipient_name": "John Doe",
    "recipient_address": "123 Main Street, New York, NY 10001",
    "recipient_phone": "+1-234-567-8900",
    "package_description": "Electronics - Laptop",
    "weight": 2.5,
    "delivery_fee": 25,
    "estimated_delivery": "2024-01-17T00:00:00.000Z",
    "history": [
      {
        "_id": "507f1f77bcf86cd799439012",
        "status": "pending",
        "location": "Amazon Warehouse - Seattle, WA",
        "description": "Package received at warehouse",
        "createdAt": "2024-01-15T10:00:00.000Z"
      },
      {
        "_id": "507f1f77bcf86cd799439013",
        "status": "in_transit",
        "location": "Transit Hub - Denver, CO",
        "description": "Package in transit",
        "createdAt": "2024-01-15T14:00:00.000Z"
      }
    ]
  }
}
```

### Create Delivery (Requires Auth)

```bash
curl -X POST http://localhost:5000/api/deliveries \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "tracking_number": "TRK1000010",
    "customer_id": "507f1f77bcf86cd799439011",
    "sender_name": "Tech Hub",
    "sender_address": "500 Test Street, California",
    "recipient_name": "Jane Smith",
    "recipient_address": "789 Main Ave, Los Angeles, CA",
    "recipient_phone": "+1-234-567-8905",
    "package_description": "Smart Device",
    "weight": 1.5,
    "delivery_fee": 15,
    "estimated_delivery": "2024-01-20T00:00:00.000Z"
  }'
```

## Database Migration

If you have existing MySQL data, you'll need to migrate it to MongoDB:

### Option 1: Manual Migration Script

Create `backend/scripts/migrate.js`:

```javascript
const mongoose = require("mongoose");
const mysql = require("mysql");
require("dotenv").config();

// Your migration logic here
// Read from MySQL, write to MongoDB
```

```bash
node backend/scripts/migrate.js
```

### Option 2: Use MongoDB Migration Tools

- MongoDB Atlas has built-in migration tools
- Use Compass GUI for manual import/export

## Troubleshooting

### MongoDB Connection Error

**Error:** `Connection refused at 127.0.0.1:27017`

**Solution:**

- Make sure MongoDB is running locally with `mongod`
- Or use MongoDB Atlas connection string in `.env`

### CORS Error

**Error:** `Access to XMLHttpRequest blocked by CORS policy`

**Solution:**

- Check `CORS_URL` in backend `.env` matches frontend URL
- Default: `CLIENT_URL=http://localhost:3000`

### Port Already in Use

**Error:** `Error: listen EADDRINUSE: address already in use :::5000`

**Solution:**

```bash
# Kill process on port 5000
# Windows
netstat -ano | findstr :5000
taskkill /PID <PID> /F

# macOS/Linux
lsof -i :5000
kill -9 <PID>
```

### Token Expired

**Error:** `Json Web Token is expired`

**Solution:**

- Login again to get a new token
- Increase `JWT_EXPIRE` in `.env` if needed

## Production Deployment

### Backend (Node.js)

**Using Heroku:**

```bash
heroku create your-app-name
git push heroku main
```

**Using PM2:**

```bash
npm install -g pm2
pm2 start src/server.js --name "delivery-api"
pm2 save
pm2 startup
```

### Frontend (React)

**Build for production:**

```bash
npm run build
```

**Deploy to Vercel:**

```bash
npm install -g vercel
vercel
```

## Additional Resources

- [Express.js Documentation](https://expressjs.com/)
- [Mongoose ODM](https://mongoosejs.com/)
- [React Documentation](https://react.dev/)
- [MongoDB Documentation](https://docs.mongodb.com/)
- [JWT Introduction](https://jwt.io/)

## Support

For issues or questions, check:

1. Backend logs: `logs/` directory
2. Browser console: F12 → Console tab
3. Network requests: F12 → Network tab

---

**Project created:** May 8, 2026
**Last updated:** May 8, 2026
