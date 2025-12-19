const session = require("express-session");
const RedisStore = require("connect-redis").default;
const redis = require("redis");

// Create Redis client
const redisClient = redis.createClient({
  socket: { host: "127.0.0.1", port: 6379 }
});

redisClient.connect().catch(console.error);

// Configure session middleware
app.use(
  session({
    store: new RedisStore({ client: redisClient }),
    secret: "your_secret_key",
    resave: false,
    saveUninitialized: false,
    cookie: { maxAge: 1000 * 60 * 60 }
  })
);
