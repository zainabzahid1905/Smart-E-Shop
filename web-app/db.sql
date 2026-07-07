
-- Users Table (Admin + Customers)
CREATE TABLE "UserTbl" (
    "Uid"       SERIAL PRIMARY KEY,
    "Uname"     VARCHAR(50)  NOT NULL,
    "Uemail"    VARCHAR(100) NOT NULL UNIQUE,
    "Upassword" VARCHAR(255) NOT NULL,
    "Role"      VARCHAR(10)  NOT NULL DEFAULT 'User'
);

-- Insert Admin 
INSERT INTO "UserTbl" ("Uname", "Uemail", "Upassword", "Role")
VALUES ('admin', 'admin@gmail.com', 'admin123', 'Admin');

-- Categories Table
CREATE TABLE "CategoryTbl" (
    "Catid"   SERIAL PRIMARY KEY,
    "CatName" VARCHAR(50) NOT NULL UNIQUE
);

-- Sample Categories
INSERT INTO "CategoryTbl" ("CatName") VALUES
('Electronics'), ('Clothing'), ('Groceries'), ('Furniture'), ('Books');

-- Products Table
CREATE TABLE "ProductTbl" (
    "ProdId"    SERIAL PRIMARY KEY,
    "ProdName"  VARCHAR(100) NOT NULL,
    "ProdQty"   INT          NOT NULL DEFAULT 0,
    "ProdPrice" INT          NOT NULL,
    "ProdDesc"  VARCHAR(255) NOT NULL,
    "CatId"     INT          NOT NULL REFERENCES "CategoryTbl"("Catid"),
    "ImagePath" VARCHAR(255)
);

-- Cart Table
CREATE TABLE "CartTbl" (
    "CartId"   SERIAL PRIMARY KEY,
    "UserId"   INT       NOT NULL REFERENCES "UserTbl"("Uid") ON DELETE CASCADE,
    "ProdId"   INT       NOT NULL REFERENCES "ProductTbl"("ProdId") ON DELETE CASCADE,
    "Quantity" INT       NOT NULL DEFAULT 1,
    "AddedAt"  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE ("UserId", "ProdId")
);

-- Orders Table
CREATE TABLE "OrderTbl" (
    "OrderId"   SERIAL PRIMARY KEY,
    "UserId"    INT          NOT NULL REFERENCES "UserTbl"("Uid"),
    "OrderDate" TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "TotalAmt"  INT          NOT NULL,
    "Status"    VARCHAR(20)  NOT NULL DEFAULT 'Pending'
);

-- Order Details Table
CREATE TABLE "OrderDetailsTbl" (
    "OrderDetailId" SERIAL PRIMARY KEY,
    "OrderId"       INT NOT NULL REFERENCES "OrderTbl"("OrderId") ON DELETE CASCADE,
    "ProdId"        INT NOT NULL REFERENCES "ProductTbl"("ProdId"),
    "Quantity"      INT NOT NULL,
    "Price"         INT NOT NULL
);