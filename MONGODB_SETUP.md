# MongoDB Setup & Seed Data Guide

## Installation

### 1. Local MongoDB Installation

**Windows:**

```bash
# Download from https://www.mongodb.com/try/download/community
# Run installer and follow steps
# Start MongoDB:
net start MongoDB
```

**macOS (Homebrew):**

```bash
brew tap mongodb/brew
brew install mongodb-community
brew services start mongodb-community
```

**Linux (Ubuntu):**

```bash
curl https://www.mongodb.org/static/pgp/server-6.0.asc | sudo apt-key add -
echo "deb [ arch=amd64,arm64 ] https://repo.mongodb.org/apt/ubuntu focal/mongodb-org/6.0 multiverse" | sudo tee /etc/apt/sources.list.d/mongodb-org-6.0.list
sudo apt-get update
sudo apt-get install -y mongodb-org
sudo systemctl start mongod
```

### 2. MongoDB Atlas (Cloud)

1. Go to https://www.mongodb.com/cloud/atlas
2. Create account
3. Create project and cluster
4. Add IP to whitelist
5. Get connection string: `mongodb+srv://username:password@cluster.mongodb.net/delivery_tracking`
6. Add to `.env`

### 3. Verify Installation

```bash
# Test if MongoDB is running
mongo --eval "db.version()"
```

## Seed Sample Data

### Create Seed Script

Create `backend/scripts/seed.js`:

```javascript
const mongoose = require("mongoose");
const bcrypt = require("bcryptjs");
require("dotenv").config();

const User = require("../src/models/User");
const Customer = require("../src/models/Customer");
const Delivery = require("../src/models/Delivery");
const TrackingHistory = require("../src/models/TrackingHistory");

const seedDatabase = async () => {
  try {
    // Connect to MongoDB
    await mongoose.connect(process.env.MONGODB_URI, {
      useNewUrlParser: true,
      useUnifiedTopology: true,
    });

    console.log("✅ Connected to MongoDB");

    // Clear existing data
    await User.deleteMany({});
    await Customer.deleteMany({});
    await Delivery.deleteMany({});
    await TrackingHistory.deleteMany({});

    console.log("🗑️  Cleared existing data");

    // Create admin users
    const adminPassword = await bcrypt.hash("admin123", 10);
    const users = await User.insertMany([
      {
        username: "admin",
        email: "admin@delivery.com",
        password: adminPassword,
        full_name: "System Administrator",
        role: "admin",
      },
      {
        username: "staff1",
        email: "staff1@delivery.com",
        password: adminPassword,
        full_name: "Staff Member",
        role: "staff",
      },
    ]);

    console.log("👥 Created admin users");

    // Create customers
    const customers = await Customer.insertMany([
      {
        name: "John Doe",
        email: "john.doe@email.com",
        phone: "+1-234-567-8900",
        address: "123 Main Street, New York, NY 10001",
      },
      {
        name: "Jane Smith",
        email: "jane.smith@email.com",
        phone: "+1-234-567-8901",
        address: "456 Oak Avenue, Los Angeles, CA 90001",
      },
      {
        name: "Robert Johnson",
        email: "robert.j@email.com",
        phone: "+1-234-567-8902",
        address: "789 Pine Road, Chicago, IL 60601",
      },
    ]);

    console.log("👤 Created customers");

    // Create deliveries
    const deliveries = await Delivery.insertMany([
      {
        tracking_number: "TRK1000001",
        customer_id: customers[0]._id,
        sender_name: "Amazon Warehouse",
        sender_address: "100 Warehouse Blvd, Seattle, WA",
        recipient_name: "John Doe",
        recipient_address: "123 Main Street, New York, NY 10001",
        recipient_phone: "+1-234-567-8900",
        package_description: "Electronics - Laptop",
        weight: 2.5,
        status: "in_transit",
        current_location: "Distribution Center - Newark, NJ",
        delivery_fee: 25,
        estimated_delivery: new Date(Date.now() + 2 * 24 * 60 * 60 * 1000),
      },
      {
        tracking_number: "TRK1000002",
        customer_id: customers[1]._id,
        sender_name: "Fashion Store",
        sender_address: "200 Fashion Ave, New York, NY",
        recipient_name: "Jane Smith",
        recipient_address: "456 Oak Avenue, Los Angeles, CA 90001",
        recipient_phone: "+1-234-567-8901",
        package_description: "Clothing Package",
        weight: 1.2,
        status: "out_for_delivery",
        current_location: "Local Hub - Los Angeles, CA",
        delivery_fee: 15,
        estimated_delivery: new Date(Date.now() + 0 * 24 * 60 * 60 * 1000),
      },
      {
        tracking_number: "TRK1000003",
        customer_id: customers[2]._id,
        sender_name: "Books Express",
        sender_address: "300 Library St, Boston, MA",
        recipient_name: "Robert Johnson",
        recipient_address: "789 Pine Road, Chicago, IL 60601",
        recipient_phone: "+1-234-567-8902",
        package_description: "Books Collection",
        weight: 3.0,
        status: "delivered",
        current_location: "Delivered",
        delivery_fee: 20,
        estimated_delivery: new Date(Date.now() - 1 * 24 * 60 * 60 * 1000),
        actual_delivery: new Date(Date.now() - 1 * 24 * 60 * 60 * 1000),
      },
    ]);

    console.log("📦 Created deliveries");

    // Create tracking history
    const history = await TrackingHistory.insertMany([
      {
        delivery_id: deliveries[0]._id,
        status: "pending",
        location: "Amazon Warehouse - Seattle, WA",
        description: "Package received at warehouse",
      },
      {
        delivery_id: deliveries[0]._id,
        status: "in_transit",
        location: "Transit Hub - Denver, CO",
        description: "Package in transit",
      },
      {
        delivery_id: deliveries[0]._id,
        status: "in_transit",
        location: "Distribution Center - Newark, NJ",
        description: "Arrived at distribution center",
      },
      {
        delivery_id: deliveries[1]._id,
        status: "pending",
        location: "Fashion Store - New York, NY",
        description: "Package picked up",
      },
      {
        delivery_id: deliveries[1]._id,
        status: "in_transit",
        location: "Transit Hub - Las Vegas, NV",
        description: "In transit to destination",
      },
      {
        delivery_id: deliveries[1]._id,
        status: "out_for_delivery",
        location: "Local Hub - Los Angeles, CA",
        description: "Out for delivery",
      },
      {
        delivery_id: deliveries[2]._id,
        status: "pending",
        location: "Books Express - Boston, MA",
        description: "Order confirmed",
      },
      {
        delivery_id: deliveries[2]._id,
        status: "in_transit",
        location: "Transit Hub - Cleveland, OH",
        description: "In transit",
      },
      {
        delivery_id: deliveries[2]._id,
        status: "out_for_delivery",
        location: "Local Hub - Chicago, IL",
        description: "Out for delivery",
      },
      {
        delivery_id: deliveries[2]._id,
        status: "delivered",
        location: "Delivered",
        description: "Package delivered successfully",
      },
    ]);

    console.log("📍 Created tracking history");

    console.log("\\n✅ Database seeded successfully!");
    console.log("\\n📊 Summary:");
    console.log(`   Users: ${users.length}`);
    console.log(`   Customers: ${customers.length}`);
    console.log(`   Deliveries: ${deliveries.length}`);
    console.log(`   Tracking history entries: ${history.length}`);

    process.exit(0);
  } catch (error) {
    console.error("❌ Error seeding database:", error);
    process.exit(1);
  }
};

seedDatabase();
```

### Run Seed Script

```bash
node backend/scripts/seed.js
```

Output:

```
✅ Connected to MongoDB
🗑️  Cleared existing data
👥 Created admin users
👤 Created customers
📦 Created deliveries
📍 Created tracking history

✅ Database seeded successfully!

📊 Summary:
   Users: 2
   Customers: 3
   Deliveries: 3
   Tracking history entries: 10
```

## Verify Data in MongoDB

### Using MongoDB Shell

```bash
mongo delivery_tracking

# Check users
db.users.find().pretty()

# Check customers
db.customers.find().pretty()

# Check deliveries
db.deliveries.find().pretty()

# Check tracking history
db.trackinghistories.find().pretty()
```

### Using MongoDB Compass (GUI)

1. Download MongoDB Compass: https://www.mongodb.com/products/compass
2. Connect to `mongodb://localhost:27017`
3. Browse databases and collections visually

## Database Collections Reference

### users

```javascript
{
  _id: ObjectId,
  username: String,
  email: String,
  password: String (hashed),
  full_name: String,
  role: "admin" | "staff",
  createdAt: Date,
  updatedAt: Date
}
```

### customers

```javascript
{
  _id: ObjectId,
  name: String,
  email: String,
  phone: String,
  address: String,
  createdAt: Date,
  updatedAt: Date
}
```

### deliveries

```javascript
{
  _id: ObjectId,
  tracking_number: String (unique),
  customer_id: ObjectId (reference),
  sender_name: String,
  sender_address: String,
  recipient_name: String,
  recipient_address: String,
  recipient_phone: String,
  package_description: String,
  weight: Number,
  status: "pending" | "in_transit" | "out_for_delivery" | "delivered" | "failed",
  current_location: String,
  delivery_fee: Number,
  estimated_delivery: Date,
  actual_delivery: Date (optional),
  notes: String (optional),
  createdAt: Date,
  updatedAt: Date
}
```

### trackinghistories

```javascript
{
  _id: ObjectId,
  delivery_id: ObjectId (reference),
  status: String,
  location: String,
  description: String,
  createdAt: Date
}
```

## Query Examples

```javascript
// Find delivery by tracking number
db.deliveries.findOne({ tracking_number: "TRK1000001" });

// Find all deliveries in transit
db.deliveries.find({ status: "in_transit" });

// Find all deliveries for a customer
db.deliveries.find({ customer_id: ObjectId("...") });

// Get latest tracking history for a delivery
db.trackinghistories
  .find({ delivery_id: ObjectId("...") })
  .sort({ createdAt: -1 })
  .limit(1);

// Update delivery status
db.deliveries.updateOne(
  { _id: ObjectId("...") },
  { $set: { status: "delivered", current_location: "Delivered" } },
);

// Count deliveries by status
db.deliveries.aggregate([{ $group: { _id: "$status", count: { $sum: 1 } } }]);
```

## Backup & Restore

### Backup

```bash
# Backup all databases
mongodump --out ./backup

# Backup specific database
mongodump --db delivery_tracking --out ./backup
```

### Restore

```bash
# Restore all databases
mongorestore ./backup

# Restore specific database
mongorestore --db delivery_tracking ./backup/delivery_tracking
```

## Troubleshooting

**Connection refused?**

- Make sure MongoDB is running: `brew services start mongodb-community`
- Check connection string in `.env`

**Permission denied?**

- Ensure MongoDB data directory has write permissions
- Run with sudo if necessary

**Data not showing?**

- Check you're using correct database name: `delivery_tracking`
- Run seed script again

---

**Created:** May 8, 2026
