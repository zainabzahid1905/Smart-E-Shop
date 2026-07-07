#include <iostream>
#include <string>
#include <iomanip>
#include <ctime>
#include<cmath>
#include <cstdlib>
#include <fstream>
#include <sstream>
#include <vector>
#include <queue>
#include <stack>
#include <algorithm>
using namespace std;

// ===================== CONSTANTS & COLORS =====================
#define RESET   "\033[0m"
#define RED     "\033[31m"
#define GREEN   "\033[32m"
#define YELLOW  "\033[33m"
#define BLUE    "\033[34m"
#define MAGENTA "\033[35m"
#define CYAN    "\033[36m"
#define BOLD    "\033[1m"

// ===================== FILE NAMES =====================
const string PRODUCTS_FILE = "products.txt";
const string USERS_FILE = "users.txt";
const string ORDERS_FILE = "orders.txt";
const string CART_FILE = "cart.txt";

// ===================== TREE IMPLEMENTATION =====================
struct TreeNode {
    string category;
    vector<int> productIds;
    TreeNode* left;
    TreeNode* right;
    
    TreeNode(string cat) {
        category = cat;
        left = NULL;
        right = NULL;
    }
};

class CategoryTree {
private:
    TreeNode* root;
    
    TreeNode* insert(TreeNode* node, string category, int productId) {
        if (node == NULL) {
            node = new TreeNode(category);
            node->productIds.push_back(productId);
            return node;
        }
        if (category == node->category) {
            node->productIds.push_back(productId);
        } else if (category < node->category) {
            node->left = insert(node->left, category, productId);
        } else {
            node->right = insert(node->right, category, productId);
        }
        return node;
    }
    
    TreeNode* search(TreeNode* node, string category) {
        if (node == NULL || node->category == category) return node;
        if (category < node->category) return search(node->left, category);
        return search(node->right, category);
    }
    
    void inorder(TreeNode* node) {
        if (node != NULL) {
            inorder(node->left);
            cout << "Category: " << node->category << " (Products: " << node->productIds.size() << ")" << endl;
            inorder(node->right);
        }
    }
    
public:
    CategoryTree() { root = NULL; }
    
    void addProduct(string category, int productId) {
        root = insert(root, category, productId);
    }
    
    vector<int> getProductsByCategory(string category) {
        TreeNode* node = search(root, category);
        if (node != NULL) return node->productIds;
        return vector<int>();
    }
    
    void displayAllCategories() {
        cout << "\n" << CYAN << "PRODUCT CATEGORIES (Binary Tree):" << RESET << endl;
        cout << "=====================================" << endl;
        inorder(root);
    }
};

// ===================== SIMPLE DATA STRUCTURES =====================
struct ProductNode {
    int id;
    string name, category, description;
    double price;
    int stock;
    double discount;
    time_t createdDate;
    double rating;
    ProductNode* next;
    
    ProductNode(int id, string name, string cat, string desc, double price, int stock, double discount) {
        this->id = id;
        this->name = name;
        this->category = cat;
        this->description = desc;
        this->price = price;
        this->stock = stock;
        this->discount = discount;
        this->rating = 4.0;
        time(&createdDate);
        next = NULL;
    }
    
    double getDiscountedPrice() { return price * (1 - discount/100); }
    
    void display() {
        cout << "\n" << CYAN << "+----------------------------------+" << RESET << endl;
        cout << CYAN << "| " << BOLD << left << setw(28) << name << "|" << RESET << endl;
        cout << CYAN << "+----------------------------------+" << RESET << endl;
        cout << "| ID: " << setw(24) << id << "|" << endl;
        cout << "| Category: " << setw(19) << category << "|" << endl;
        cout << "| Price: " << YELLOW << "Rs." << setw(18) << fixed << setprecision(2) << price;
        if (discount > 0) {
            cout << RESET << "|" << endl;
            cout << "| Discount: " << RED << setw(17) << discount << "%" << RESET << "|" << endl;
            cout << "| Final: " << GREEN << "Rs." << setw(18) << getDiscountedPrice() << RESET << "|" << endl;
        } else {
            cout << RESET << "|" << endl;
            cout << "| " << setw(29) << " " << "|" << endl;
            cout << "| Final: " << GREEN << "Rs." << setw(18) << price << RESET << "|" << endl;
        }
        cout << "| Stock: " << setw(22);
        if (stock > 10) cout << GREEN << stock << RESET;
        else if (stock > 0) cout << YELLOW << stock << RESET;
        else cout << RED << "Out of Stock" << RESET;
        cout << "|" << endl;
        cout << "| Rating: ";
        for(int i = 0; i < 5; i++) i < int(rating) ? cout << YELLOW << "*" << RESET : cout << "-";
        cout << " " << rating << "/5 |" << endl;
        cout << CYAN << "+----------------------------------+" << RESET << endl;
    }
    
    string toString() {
        return to_string(id) + "," + name + "," + category + "," + description + "," +
               to_string(price) + "," + to_string(stock) + "," + to_string(discount) + "," +
               to_string(rating) + "," + to_string(createdDate);
    }
};

class ProductList {
private:
    ProductNode* head;
    int count;
    
public:
    ProductList() { head = NULL; count = 0; }
    
    void addProduct(int id, string name, string cat, string desc, double price, int stock, double discount) {
        ProductNode* newNode = new ProductNode(id, name, cat, desc, price, stock, discount);
        if (head == NULL) head = newNode;
        else {
            ProductNode* temp = head;
            while (temp->next != NULL) temp = temp->next;
            temp->next = newNode;
        }
        count++;
    }
    
    ProductNode* findById(int id) {
        ProductNode* temp = head;
        while (temp != NULL) {
            if (temp->id == id) return temp;
            temp = temp->next;
        }
        return NULL;
    }
    
    void displayAll() {
        ProductNode* temp = head;
        while (temp != NULL) {
            temp->display();
            temp = temp->next;
        }
    }
    
    int getCount() { return count; }
    ProductNode* getHead() { return head; }
    
    void saveToFile() {
        ofstream file(PRODUCTS_FILE);
        if (file.is_open()) {
            ProductNode* temp = head;
            while (temp != NULL) {
                file << temp->toString() << endl;
                temp = temp->next;
            }
            file.close();
        }
    }
    
    void loadFromFile() {
        ifstream file(PRODUCTS_FILE);
        if (file.is_open()) {
            string line;
            while (getline(file, line)) {
                stringstream ss(line);
                string token;
                getline(ss, token, ',');
                int id = stoi(token);
                string name, category, desc;
                getline(ss, name, ',');
                getline(ss, category, ',');
                getline(ss, desc, ',');
                getline(ss, token, ',');
                double price = stod(token);
                getline(ss, token, ',');
                int stock = stoi(token);
                getline(ss, token, ',');
                double discount = stod(token);
                addProduct(id, name, category, desc, price, stock, discount);
            }
            file.close();
        }
    }
};

struct User {
    string username, password, name, email, phone, type;
    double walletBalance;
    time_t registrationDate;
    
    User(string uname, string pwd, string n, string em, string ph, string t) {
        username = uname;
        password = pwd;
        name = n;
        email = em;
        phone = ph;
        type = t;
        walletBalance = 0.0;
        time(&registrationDate);
    }
    
    string toString() {
        return username + "," + password + "," + name + "," + email + "," +
               phone + "," + type + "," + to_string(registrationDate) + "," + to_string(walletBalance);
    }
};

class UserArray {
private:
    User* users[100];
    int count;
    
public:
    UserArray() { count = 0; for (int i = 0; i < 100; i++) users[i] = NULL; }
    
    bool addUser(string username, string password, string name, string email, string phone, string type) {
        for (int i = 0; i < count; i++) {
            if (users[i]->username == username) return false;
        }
        if (count < 100) {
            users[count] = new User(username, password, name, email, phone, type);
            count++;
            return true;
        }
        return false;
    }
    
    User* findUser(string username, string password) {
        for (int i = 0; i < count; i++) {
            if (users[i]->username == username && users[i]->password == password) return users[i];
        }
        return NULL;
    }
    
    bool userExists(string username) {
        for (int i = 0; i < count; i++) {
            if (users[i]->username == username) return true;
        }
        return false;
    }
    
    void saveToFile() {
        ofstream file(USERS_FILE);
        if (file.is_open()) {
            for (int i = 0; i < count; i++) file << users[i]->toString() << endl;
            file.close();
        }
    }
    
    void loadFromFile() {
        ifstream file(USERS_FILE);
        if (file.is_open()) {
            string line;
            while (getline(file, line)) {
                stringstream ss(line);
                string token;
                string username, password, name, email, phone, type;
                getline(ss, username, ',');
                getline(ss, password, ',');
                getline(ss, name, ',');
                getline(ss, email, ',');
                getline(ss, phone, ',');
                getline(ss, type, ',');
                getline(ss, token, ',');
                getline(ss, token, ',');
                addUser(username, password, name, email, phone, type);
            }
            file.close();
        }
    }
    
    int getCount() { return count; }
};

struct CartItem {
    ProductNode* product;
    int quantity;
    double itemTotal;
    
    CartItem(ProductNode* p, int qty) {
        product = p;
        quantity = qty;
        itemTotal = p->getDiscountedPrice() * qty;
    }
};

class CartStack {
private:
    CartItem* items[100];
    int top;
    double shippingFee;
    
public:
    CartStack() { top = -1; shippingFee = 50.0; }
    
    void push(ProductNode* product, int quantity) {
        for (int i = 0; i <= top; i++) {
            if (items[i]->product->id == product->id) {
                items[i]->quantity += quantity;
                items[i]->itemTotal = items[i]->product->getDiscountedPrice() * items[i]->quantity;
                return;
            }
        }
        if (top < 99) {
            top++;
            items[top] = new CartItem(product, quantity);
        }
    }
    
    void removeItem(int productId) {
        CartItem* newItems[100];
        int newTop = -1;
        for (int i = 0; i <= top; i++) {
            if (items[i]->product->id != productId) {
                newTop++;
                newItems[newTop] = items[i];
            }
        }
        for (int i = 0; i <= newTop; i++) items[i] = newItems[i];
        top = newTop;
    }
    
    void updateQuantity(int productId, int newQty) {
        for (int i = 0; i <= top; i++) {
            if (items[i]->product->id == productId) {
                items[i]->quantity = newQty;
                items[i]->itemTotal = items[i]->product->getDiscountedPrice() * newQty;
                return;
            }
        }
    }
    
    double getSubtotal() {
        double total = 0;
        for (int i = 0; i <= top; i++) total += items[i]->itemTotal;
        return total;
    }
    
    double getTotal() { return getSubtotal() + shippingFee; }
    
    void display() {
        cout << "\n" << MAGENTA << "+-------------------------------------+" << RESET << endl;
        cout << MAGENTA << "|          " << BOLD << "SHOPPING CART" << RESET << MAGENTA << "           |" << RESET << endl;
        cout << MAGENTA << "+-------------------------------------+" << RESET << endl;
        
        if (top < 0) {
            cout << "|            Cart is empty            |" << endl;
        } else {
            for (int i = 0; i <= top; i++) {
                cout << "| " << left << setw(20) << items[i]->product->name 
                     << " x" << setw(3) << items[i]->quantity 
                     << " Rs." << setw(10) << fixed << setprecision(2) << items[i]->itemTotal 
                     << "|" << endl;
            }
            cout << MAGENTA << "+-------------------------------------+" << RESET << endl;
            cout << "| Subtotal:" << setw(22) << right 
                 << "Rs." << fixed << setprecision(2) << getSubtotal() << " |" << endl;
            cout << "| Shipping:" << setw(22) << right 
                 << "Rs." << shippingFee << " |" << endl;
            cout << MAGENTA << "+-------------------------------------+" << RESET << endl;
            cout << BOLD << "| Total:" << setw(25) << right 
                 << GREEN << "Rs." << getTotal() << RESET << BOLD << " |" << RESET << endl;
        }
        cout << MAGENTA << "+-------------------------------------+" << RESET << endl;
    }
    
    void clear() { top = -1; }
    int getItemCount() { return top + 1; }
    CartItem* getItem(int index) { 
        if (index >= 0 && index <= top) return items[index];
        return NULL;
    }
    
    void saveToFile(string username) {
        ofstream file(CART_FILE + "_" + username);
        if (file.is_open()) {
            for (int i = 0; i <= top; i++) {
                file << items[i]->product->id << "," << items[i]->quantity << endl;
            }
            file.close();
        }
    }
    
    void loadFromFile(string username, ProductList& products) {
        ifstream file(CART_FILE + "_" + username);
        if (file.is_open()) {
            clear();
            string line;
            while (getline(file, line)) {
                stringstream ss(line);
                string token;
                getline(ss, token, ',');
                int productId = stoi(token);
                getline(ss, token, ',');
                int quantity = stoi(token);
                ProductNode* product = products.findById(productId);
                if (product) push(product, quantity);
            }
            file.close();
        }
    }
};

struct Order {
    int orderId;
    string customerUsername;
    CartItem* items[100];
    int itemCount;
    double totalAmount;
    string status;
    string paymentMethod;
    time_t orderDate;
    time_t deliveryDate;
    
    Order(int id, string user, CartStack& cart, string pm) {
        orderId = id;
        customerUsername = user;
        itemCount = cart.getItemCount();
        for (int i = 0; i < itemCount; i++) {
            CartItem* original = cart.getItem(i);
            items[i] = new CartItem(original->product, original->quantity);
        }
        totalAmount = cart.getTotal();
        status = "pending";
        paymentMethod = pm;
        time(&orderDate);
        deliveryDate = orderDate + (7 * 24 * 60 * 60);
    }
    
   void display() {
    cout << "\n----------- ORDER #" << orderId << " -----------" << endl;
    
    for (int i = 0; i < itemCount; i++) {
        cout << items[i]->product->name << " x" << items[i]->quantity 
             << " = Rs." << items[i]->itemTotal << endl;
    }
    
    cout << "-----------------------------------" << endl;
    cout << "Status: " << status << endl;
    cout << "Total: Rs." << totalAmount << endl;
    cout << "Payment: " << paymentMethod << endl;
    cout << "Order Date: " << ctime(&orderDate);
    cout << "Delivery Date: " << ctime(&deliveryDate);
    cout << "-----------------------------------" << endl;
}   
    string getStatusString() {
        if (status == "pending") return YELLOW "Pending" RESET;
        if (status == "processing") return BLUE "Processing" RESET;
        if (status == "shipped") return CYAN "Shipped" RESET;
        if (status == "delivered") return GREEN "Delivered" RESET;
        if (status == "cancelled") return RED "Cancelled" RESET;
        return "Unknown";
    }
    
    string toString() {
        string itemsStr = "";
        for (int i = 0; i < itemCount; i++) {
            itemsStr += to_string(items[i]->product->id) + ":" + to_string(items[i]->quantity) + ";";
        }
        if (!itemsStr.empty()) itemsStr.pop_back();
        return to_string(orderId) + "," + customerUsername + "," + itemsStr + "," +
               to_string(totalAmount) + "," + status + "," +
               paymentMethod + "," + to_string(orderDate) + "," +
               to_string(deliveryDate);
    }
};

class OrderQueue {
private:
    Order* orders[1000];
    int front, rear, count;
    
public:
    OrderQueue() { front = 0; rear = -1; count = 0; }
    
    void enqueue(Order* order) {
        if (count < 1000) {
            rear = (rear + 1) % 1000;
            orders[rear] = order;
            count++;
        }
    }
    
    void displayAll() {
        for (int i = 0; i < count; i++) {
            Order* order = getOrder(i);
            order->display();
        }
    }
    
    Order** getOrdersByUser(string username, int& userOrderCount) {
        Order** userOrders = new Order*[100];
        userOrderCount = 0;
        for (int i = 0; i < count; i++) {
            Order* order = getOrder(i);
            if (order->customerUsername == username) {
                userOrders[userOrderCount] = order;
                userOrderCount++;
            }
        }
        return userOrders;
    }
    
    Order* getOrder(int index) {
        if (index >= 0 && index < count) return orders[(front + index) % 1000];
        return NULL;
    }
    
    int getCount() { return count; }
    double getTotalRevenue() {
        double revenue = 0;
        for (int i = 0; i < count; i++) revenue += getOrder(i)->totalAmount;
        return revenue;
    }
    
    void saveToFile() {
        ofstream file(ORDERS_FILE);
        if (file.is_open()) {
            for (int i = 0; i < count; i++) file << getOrder(i)->toString() << endl;
            file.close();
        }
    }
    
    void loadFromFile(ProductList& products) {
        ifstream file(ORDERS_FILE);
        if (file.is_open()) {
            string line;
            while (getline(file, line)) {
                stringstream ss(line);
                string token;
                getline(ss, token, ',');
                int orderId = stoi(token);
                string customerUsername;
                getline(ss, customerUsername, ',');
                CartStack dummyCart;
                getline(ss, token, ',');
                stringstream itemsStream(token);
                while (getline(itemsStream, token, ';')) {
                    size_t colonPos = token.find(':');
                    if (colonPos != string::npos) {
                        int productId = stoi(token.substr(0, colonPos));
                        int quantity = stoi(token.substr(colonPos + 1));
                        ProductNode* product = products.findById(productId);
                        if (product) dummyCart.push(product, quantity);
                    }
                }
                getline(ss, token, ',');
                double totalAmount = stod(token);
                string status, paymentMethod;
                getline(ss, status, ',');
                getline(ss, paymentMethod, ',');
                getline(ss, token, ',');
                getline(ss, token, ',');
                Order* order = new Order(orderId, customerUsername, dummyCart, paymentMethod);
                order->status = status;
                enqueue(order);
            }
            file.close();
        }
    }
};

// ===================== DISPLAY FUNCTIONS =====================
void displayHeader(string title) {
    cout << "\n" << GREEN << "================================================" << RESET << endl;
    cout << GREEN << BOLD << title << RESET << endl;
    cout << GREEN << "================================================" << RESET << endl;
}

struct MenuOption {
    int number;
    string text;
};

void displayMenu(MenuOption options[], int optionCount) {
    cout << "\n" << CYAN << "+------------------------------+" << RESET << endl;
    for (int i = 0; i < optionCount; i++) {
        cout << CYAN << "| " << BOLD << options[i].number << ". " << left << setw(25) 
             << options[i].text << CYAN << "|" << RESET << endl;
    }
    cout << CYAN << "| 0. " << left << setw(25) << "Exit/Back" << CYAN << "|" << RESET << endl;
    cout << CYAN << "+------------------------------+" << RESET << endl;
    cout << "\n" << YELLOW << "Select option: " << RESET;
}

// ===================== MAIN APPLICATION =====================
class ECommerceSystem {
private:
    ProductList products;
    UserArray users;
    OrderQueue orders;
    CartStack cart;
    CategoryTree categoryTree;
    User* currentUser;
    
public:
    ECommerceSystem() {
        currentUser = NULL;
        loadAllData();
        if (products.getCount() == 0) initializeDefaultData();
        buildCategoryTree();
    }
    
    void buildCategoryTree() {
        ProductNode* current = products.getHead();
        while (current != NULL) {
            categoryTree.addProduct(current->category, current->id);
            current = current->next;
        }
    }
    
    void loadAllData() {
        products.loadFromFile();
        users.loadFromFile();
        orders.loadFromFile(products);
    }
    
    void saveAllData() {
        products.saveToFile();
        users.saveToFile();
        orders.saveToFile();
    }
    
    void initializeDefaultData() {
        products.addProduct(1, "iPhone 14 Pro", "Electronics", "Latest Apple smartphone", 299999.99, 50, 5.0);
        products.addProduct(2, "Nike Air Max", "Footwear", "Comfortable running shoes", 14999.99, 100, 10.0);
        products.addProduct(3, "Leather Jacket", "Fashion", "Genuine leather jacket", 7999.99, 25, 15.0);
        products.addProduct(4, "Coffee Maker", "Home Appliances", "Automatic espresso machine", 45999.99, 15, 0);
        products.addProduct(5, "Wireless Headphones", "Electronics", "Noise cancelling headphones", 19999.99, 30, 20.0);
        products.addProduct(6, "Python Programming Book", "Books", "Learn Python from scratch", 2999.99, 100, 5.0);
        products.addProduct(7, "Samsung TV", "Electronics", "4K Smart TV", 89999.99, 20, 10.0);
        products.addProduct(8, "Running Shoes", "Footwear", "Lightweight running shoes", 7999.99, 50, 5.0);
        users.addUser("admin", "admin123", "System Admin", "admin@shop.com", "03001234567", "admin");
        saveAllData();
    }
    
    void run() {
        while (true) {
            system("clear || cls");
            displayHeader("SMARTSHOP E-COMMERCE");
            cout << "\n   " << MAGENTA << BOLD << "Welcome to SmartShop E-Commerce Management System" << RESET << endl;
            cout << BLUE << 
"     _______..___  ___.      ___      .______     .___________.    _______           _______. __    __    ______   .______   \n"
"    /       ||   \\/   |     /   \\     |   _  \\    |           |   |   ____|         /       ||  |  |  |  /  __  \\  |   _  \\  \n"
"   |   (----`|  \\  /  |    /  ^  \\    |  |_)  |   `---|  |----`   |  |__    ______ |   (----`|  |__|  | |  |  |  | |  |_)  | \n"
"    \\   \\    |  |\\/|  |   /  /_\\  \\   |      /        |  |        |   __|  |______| \\   \\    |   __   | |  |  |  | |   ___/  \n"
".----)   |   |  |  |  |  /  _____  \\  |  |\\  \\----.   |  |        |  |____      .----)   |   |  |  |  | |  `--'  | |  |      \n"
"|_______/    |__|  |__| /__/     \\__\\ | _| `._____|   |__|        |_______|     |_______/    |__|  |__|  \\______/  | _|      \n"
<< RESET << endl;
            cout << "\n   " << CYAN << "Buy Anything, Anytime, Anywhere!" << RESET << endl;
            
            MenuOption mainMenu[6];
            mainMenu[0] = {1, "Customer Login"};
            mainMenu[1] = {2, "Create New Account"};
            mainMenu[2] = {3, "Admin Login"};
            mainMenu[3] = {4, "About System"};
            mainMenu[4] = {5, "View Categories (Tree)"};
            mainMenu[5] = {6, "Exit"};
            
            displayMenu(mainMenu, 6);
            
            int choice;
            cin >> choice;
            
            switch(choice) {
                case 1: customerLogin(); break;
                case 2: createAccount(); break;
                case 3: adminLogin(); break;
                case 4: showAbout(); break;
                case 5: 
                    categoryTree.displayAllCategories();
                    cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
                    cin.ignore(); cin.get();
                    break;
                case 6: 
                    cout << "\n" << GREEN << "Thank you for shopping with SmartShop!\n" << RESET;
                    return;
                default: 
                    cout << RED << "\nInvalid choice! Please try again.\n" << RESET;
                    cin.ignore(); cin.get();
            }
        }
    }

private:
    void customerLogin() {
        system("clear || cls");
        displayHeader("CUSTOMER LOGIN");
        string username, password;
        cout << "\n" << CYAN << "+------------------------------+" << RESET << endl;
        cout << "| " << BOLD << "Username: " << RESET; cin >> username;
        cout << "| " << BOLD << "Password: " << RESET; cin >> password;
        cout << CYAN << "+------------------------------+" << RESET << endl;
        
        currentUser = users.findUser(username, password);
        if (currentUser != NULL && currentUser->type == "customer") {
            cart.loadFromFile(username, products);
            customerDashboard();
        } else {
            cout << RED << "\nLogin failed! Invalid credentials.\n" << RESET;
            cout << YELLOW << "Don't have an account? Create one from main menu!\n" << RESET;
            cin.ignore(); cin.get();
        }
    }

    void createAccount() {
        system("clear || cls");
        displayHeader("CREATE NEW ACCOUNT");
        string username, password, name, email, phone;
        cout << "\n" << CYAN << "+--------------------------------+" << RESET << endl;
        cout << "| " << BOLD << "Enter your details:" << RESET << "           |" << endl;
        cout << CYAN << "+--------------------------------+" << RESET << endl;
        cout << "| Username: "; cin >> username;
        if (users.userExists(username)) {
            cout << RED << "\nUsername already taken! Try another.\n" << RESET;
            cin.ignore(); cin.get(); return;
        }
        cout << "| Password: "; cin >> password;
        cout << "| Full Name: "; cin.ignore(); getline(cin, name);
        cout << "| Email: "; cin >> email;
        cout << "| Phone: "; cin >> phone;
        cout << CYAN << "+--------------------------------+" << RESET << endl;
        
        if (username.empty() || password.empty() || name.empty() || email.empty() || phone.empty()) {
            cout << RED << "\nAll fields are required!\n" << RESET;
            cin.ignore(); cin.get(); return;
        }
        
        if (users.addUser(username, password, name, email, phone, "customer")) {
            users.saveToFile();
            cout << GREEN << "\nAccount created successfully!\n" << RESET;
            cout << YELLOW << "You can now login with your credentials.\n" << RESET;
            cout << "\n" << CYAN << "Auto logging you in...\n" << RESET;
            currentUser = users.findUser(username, password);
            if (currentUser != NULL) customerDashboard();
        } else cout << RED << "\nRegistration failed! Try again.\n" << RESET;
        cin.ignore(); cin.get();
    }

    void adminLogin() {
        system("clear || cls");
        displayHeader("ADMIN LOGIN");
        string username, password;
        cout << "\n" << RED << "+------------------------------+" << RESET << endl;
        cout << "| " << BOLD << "Username: " << RESET; cin >> username;
        cout << "| " << BOLD << "Password: " << RESET; cin >> password;
        cout << RED << "+------------------------------+" << RESET << endl;
        
        currentUser = users.findUser(username, password);
        if (currentUser != NULL && currentUser->type == "admin") adminDashboard();
        else {
            cout << RED << "\nAdmin access denied!\n" << RESET;
            cin.ignore(); cin.get();
        }
    }

    void customerDashboard() {
        while (true) {
            system("clear || cls");
            cout << GREEN << 
" ______  __    __       _______.___________.  ______   .___  ___.  _______ .______                       \n"
" /      ||  |  |  |     /       |           | /  __  \\  |   \\/   | |   ____||   _  \\                      \n"
"|  ,----'|  |  |  |    |   (----`---|  |----`|  |  |  | |  \\  /  | |  |__   |  |_)  |                     \n"
"|  |     |  |  |  |     \\   \\       |  |     |  |  |  | |  |\\/|  | |   __|  |      /                      \n"
"|  `----.|  `--'  | .----)   |      |  |     |  `--'  | |  |  |  | |  |____ |  |\\  \\----.                 \n"
" \\______| \\______/  |_______/       |__|      \\______/  |__|  |__| |_______|| _| `._____|                 \n"
"                                                                                                          \n"
" _______       ___           _______. __    __  .______     ______        ___      .______       _______  \n"
"|       \\     /   \\         /       ||  |  |  | |   _  \\   /  __  \\      /   \\     |   _  \\     |       \\ \n"
"|  .--.  |   /  ^  \\       |   (----`|  |__|  | |  |_)  | |  |  |  |    /  ^  \\    |  |_)  |    |  .--.  |\n"
"|  |  |  |  /  /_\\  \\       \\   \\    |   __   | |   _  <  |  |  |  |   /  /_\\  \\   |      /     |  |  |  |\n"
"|  '--'  | /  _____  \\  .----)   |   |  |  |  | |  |_)  | |  `--'  |  /  _____  \\  |  |\\  \\----.|  '--'  |\n"
"|_______/ /__/     \\__\\ |_______/    |__|  |__| |______/   \\______/  /__/     \\__\\ | _| `._____||_______/ \n"
<< RESET << endl;
            cout << "\nWelcome, " << BOLD << currentUser->name << RESET << "!\n";
            cout << "Email: " << currentUser->email << endl;
            cout << "Phone: " << currentUser->phone << endl;
            cout << "Wallet Balance: " << GREEN << "Rs. " << fixed << setprecision(2) 
                 << currentUser->walletBalance << RESET << "\n";
            
            MenuOption menu[6];
            menu[0] = {1, "Browse Products"};
            menu[1] = {2, "Search Products"};
            menu[2] = {3, "Browse by Category"};
            menu[3] = {4, "View Cart"};
            menu[4] = {5, "My Orders"};
            menu[5] = {6, "Save Cart & Logout"};
            displayMenu(menu, 6);
            int choice; cin >> choice;
            
            switch(choice) {
                case 1: browseProducts(); break;
                case 2: searchProducts(); break;
                case 3: browseByCategory(); break;
                case 4: manageCart(); break;
                case 5: viewCustomerOrders(); break;
                case 6: 
                    cart.saveToFile(currentUser->username);
                    currentUser = NULL;
                    cart.clear();
                    cout << GREEN << "\nCart saved successfully!\n" << RESET;
                    cin.ignore(); cin.get();
                    return;
                case 0: 
                    currentUser = NULL;
                    cart.clear();
                    return;
                default: cout << RED << "\nInvalid choice!\n" << RESET;
            }
            cin.ignore(); cin.get();
        }
    }

    void adminDashboard() {
        while (true) {
            system("clear || cls");
            cout << CYAN << 
" ___       _______  .___  ___.  __  .__   __.                                                         \n"
"    /   \\     |       \\ |   \\/   | |  | |  \\ |  |                                                         \n"
"   /  ^  \\    |  .--.  ||  \\  /  | |  | |   \\|  |                                                         \n"
"  /  /_\\  \\   |  |  |  ||  |\\/|  | |  | |  . `  |                                                         \n"
" /  _____  \\  |  '--'  ||  |  |  | |  | |  |\\   |                                                         \n"
"/__/     \\__\\ |_______/ |__|  |__| |__| |__| \\__|                                                         \n"
"                                                                                                          \n"
" _______       ___           _______. __    __  .______     ______        ___      .______       _______  \n"
"|       \\     /   \\         /       ||  |  |  | |   _  \\   /  __  \\      /   \\     |   _  \\     |       \\ \n"
"|  .--.  |   /  ^  \\       |   (----`|  |__|  | |  |_)  | |  |  |  |    /  ^  \\    |  |_)  |    |  .--.  |\n"
"|  |  |  |  /  /_\\  \\       \\   \\    |   __   | |   _  <  |  |  |  |   /  /_\\  \\   |      /     |  |  |  |\n"
"|  '--'  | /  _____  \\  .----)   |   |  |  |  | |  |_)  | |  `--'  |  /  _____  \\  |  |\\  \\----.|  '--'  |\n"
"|_______/ /__/     \\__\\ |_______/    |__|  |__| |______/   \\______/  /__/     \\__\\ | _| `._____||_______/ \n"
<< RESET << endl;
            cout << "\nWelcome, " << BOLD << currentUser->name << RESET << " (Admin)\n";
            cout << "Total Products: " << products.getCount() << endl;
            cout << "Total Orders: " << orders.getCount() << endl;
            
            MenuOption menu[7];
            menu[0] = {1, "Manage Products"};
            menu[1] = {2, "View All Orders"};
            menu[2] = {3, "Sales Reports"};
            menu[3] = {4, "Customer Management"};
            menu[4] = {5, "Inventory Management"};
            menu[5] = {6, "View Categories"};
            menu[6] = {7, "Save & Logout"};
            displayMenu(menu, 7);
            int choice; cin >> choice;
            
            switch(choice) {
                case 1: manageProducts(); break;
                case 2: viewAllOrders(); break;
                case 3: salesReports(); break;
                case 4: manageCustomers(); break;
                case 5: manageInventory(); break;
                case 6: 
                    categoryTree.displayAllCategories();
                    cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
                    cin.ignore(); cin.get();
                    break;
                case 7: 
                    saveAllData();
                    currentUser = NULL;
                    cout << GREEN << "\nAll data saved successfully!\n" << RESET;
                    cin.ignore(); cin.get();
                    return;
                case 0: 
                    saveAllData();
                    currentUser = NULL;
                    return;
                default: cout << RED << "\nInvalid choice!\n" << RESET;
            }
            cin.ignore(); cin.get();
        }
    }
    
    void browseProducts() {
        while (true) {
            system("clear || cls");
            displayHeader("BROWSE PRODUCTS");
            cout << "\nCategories: " << YELLOW 
                 << "Electronics | Fashion | Footwear | Home | Books" << RESET << "\n\n";
            products.displayAll();
            
            MenuOption menu[2];
            menu[0] = {1, "Add to Cart"};
            menu[1] = {2, "Search"};
            displayMenu(menu, 2);
            int choice; cin >> choice;
            
            if (choice == 1) {
                cout << "Enter Product ID to add: ";
                int id, qty; cin >> id;
                cout << "Enter Quantity: "; cin >> qty;
                ProductNode* product = products.findById(id);
                if (product && product->stock >= qty) {
                    cart.push(product, qty);
                    cout << GREEN << "\nAdded to cart!\n" << RESET;
                } else cout << RED << "\nProduct unavailable!\n" << RESET;
            } else if (choice == 2) searchProducts();
            else if (choice == 0) return;
            
            cin.ignore(); cin.get();
        }
    }

    void browseByCategory() {
        system("clear || cls");
        displayHeader("BROWSE BY CATEGORY");
        categoryTree.displayAllCategories();
        cout << "\nEnter category name to view products: ";
        string category; cin.ignore(); getline(cin, category);
        vector<int> productIds = categoryTree.getProductsByCategory(category);
        
        if (productIds.empty()) {
            cout << RED << "\nNo products found in category: " << category << RESET << endl;
        } else {
            cout << GREEN << "\nProducts in category '" << category << "':" << RESET << endl;
            for (int id : productIds) {
                ProductNode* product = products.findById(id);
                if (product) product->display();
            }
        }
        cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
        cin.get();
    }

    void searchProducts() {
        system("clear || cls");
        displayHeader("SEARCH PRODUCTS");      
        cout << "Enter search term: ";
        string term; cin.ignore(); getline(cin, term);  
        string termLower = term;
        for (int i = 0; i < termLower.length(); i++) termLower[i] = tolower(termLower[i]);
        cout << "\nSearch Results for '" << term << "':\n";
        ProductNode* current = products.getHead();
        bool found = false;
        while (current != NULL) {
            string name = current->name;
            for (int j = 0; j < name.length(); j++) name[j] = tolower(name[j]);
            string category = current->category;
            for (int j = 0; j < category.length(); j++) category[j] = tolower(category[j]);
            if (name.find(termLower) != string::npos || category.find(termLower) != string::npos) {
                current->display();
                found = true;
            }
            current = current->next;
        }
        if (!found) {
            cout << RED << "\nNo products found for '" << term << "'\n" << RESET;
        }
        cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
        cin.get();
    }

    void manageCart() {
        while (true) {
            system("clear || cls");
            displayHeader("MANAGE CART");
            cart.display();
            if (cart.getItemCount() > 0) {
                MenuOption menu[4];
                menu[0] = {1, "Update Quantity"};
                menu[1] = {2, "Remove Item"};
                menu[2] = {3, "Proceed to Checkout"};
                menu[3] = {4, "Clear Cart"};
                displayMenu(menu, 4);
                int choice; cin >> choice;
                switch(choice) {
                    case 1: {
                        cout << "Enter Product ID: ";
                        int id, qty; cin >> id;
                        cout << "Enter New Quantity: "; cin >> qty;
                        cart.updateQuantity(id, qty);
                        break;
                    }
                    case 2: {
                        cout << "Enter Product ID to remove: ";
                        int id; cin >> id;
                        cart.removeItem(id);
                        break;
                    }
                    case 3: checkout(); break;
                    case 4: cart.clear(); break;
                    case 0: return;
                }
            } else {
                cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
                cin.ignore(); cin.get(); return;
            }
            cin.ignore(); cin.get();
        }
    }

    void checkout() {
        system("clear || cls");
        displayHeader("CHECKOUT");
        cart.display();
        if (cart.getItemCount() == 0) {
            cout << RED << "\nCart is empty!\n" << RESET; return;
        }
        cout << "\n" << CYAN << "+------------------------------+" << RESET << endl;
        cout << "| " << BOLD << "Shipping to: Main Address" << RESET << " |" << endl;
        cout << CYAN << "+------------------------------+" << RESET << endl;
        cout << "\n" << BOLD << "Select Payment Method:" << RESET << endl;
        cout << "  1. Credit Card" << endl;
        cout << "  2. Bank Transfer" << endl;
        cout << "  3. EasyPaisa" << endl;
        cout << "  4. Cash on Delivery" << endl;
        int paymentChoice;
        cout << "\n" << YELLOW << "Select: " << RESET; cin >> paymentChoice;
        string pm;
        if (paymentChoice == 1) pm = "credit_card";
        else if (paymentChoice == 2) pm = "bank_transfer";
        else if (paymentChoice == 3) pm = "easypaisa";
        else pm = "cash";
        
        Order* order = new Order(orders.getCount() + 1, currentUser->username, cart, pm);
        orders.enqueue(order);
        for (int i = 0; i < cart.getItemCount(); i++) {
            CartItem* item = cart.getItem(i);
            item->product->stock -= item->quantity;
        }
        cart.clear();
        products.saveToFile();
        orders.saveToFile();
        system("clear || cls");
        displayHeader("ORDER CONFIRMED");
        order->display();
        cout << "\n" << GREEN << "Order placed successfully!\n" << RESET;
        cout << YELLOW << "Confirmation email sent to " << currentUser->email << RESET << endl;
        cin.ignore(); cin.get();
    }

    void viewCustomerOrders() {
        system("clear || cls");
        displayHeader("MY ORDERS");
        int userOrderCount;
        Order** userOrders = orders.getOrdersByUser(currentUser->username, userOrderCount);
        if (userOrderCount == 0) {
            cout << "\n" << YELLOW << "No orders found.\n" << RESET;
            cout << "Start shopping to place your first order!\n";
        } else {
            cout << "\n" << GREEN << "Your Orders (" << userOrderCount << "):\n" << RESET;
            for (int i = 0; i < userOrderCount; i++) userOrders[i]->display();
        }
        delete[] userOrders;
        cin.ignore(); cin.get();
    }

    void manageProducts() {
        while (true) {
            system("clear || cls");
            displayHeader("MANAGE PRODUCTS");
            MenuOption menu[4];
            menu[0] = {1, "Add New Product"};
            menu[1] = {2, "View All Products"};
            menu[2] = {3, "Update Stock"};
            menu[3] = {4, "Update Category Tree"};
            displayMenu(menu, 4);
            int choice; cin >> choice;
            
            switch(choice) {
                case 1: {
                    cout << "Enter product details:\n";
                    cout << "Name: ";
                    cin.ignore();
                    string name, category, desc;
                    double price;
                    int stock;
                    double discount;
                    getline(cin, name);
                    cout << "Category: "; getline(cin, category);
                    cout << "Description: "; getline(cin, desc);
                    cout << "Price: Rs. "; cin >> price;
                    cout << "Stock: "; cin >> stock;
                    cout << "Discount (%): "; cin >> discount;
                    int newId = products.getCount() + 1;
                    products.addProduct(newId, name, category, desc, price, stock, discount);
                    categoryTree.addProduct(category, newId);
                    products.saveToFile();
                    cout << GREEN << "\nProduct added successfully!\n" << RESET;
                    break;
                }
                case 2: viewProducts(); break;
                case 3: {
                    cout << "Enter Product ID to update stock: ";
                    int id, newStock; cin >> id;
                    cout << "Enter new stock quantity: "; cin >> newStock;
                    ProductNode* product = products.findById(id);
                    if (product) {
                        product->stock = newStock;
                        products.saveToFile();
                        cout << GREEN << "\nStock updated successfully!\n" << RESET;
                    } else cout << RED << "\nProduct not found!\n" << RESET;
                    break;
                }
                case 4: {
                    buildCategoryTree();
                    cout << GREEN << "\nCategory Tree updated successfully!\n" << RESET;
                    break;
                }
                case 0: return;
            }
            cin.ignore(); cin.get();
        }
    }

    void viewAllOrders() {
        system("clear || cls");
        displayHeader("ALL ORDERS");
        if (orders.getCount() == 0) {
            cout << "\n" << YELLOW << "No orders found.\n" << RESET;
        } else {
            orders.displayAll();
            double totalRevenue = orders.getTotalRevenue();
            cout << "\n" << GREEN << "SALES SUMMARY" << RESET << endl;
            cout << CYAN << "+-----------------------------------+" << RESET << endl;
            cout << "| Total Revenue: " << GREEN << "Rs. " << setw(20) << right 
                 << fixed << setprecision(2) << totalRevenue << RESET << " |" << endl;
            cout << "| Total Orders: " << setw(22) << right 
                 << orders.getCount() << " |" << endl;
            cout << "| Avg. Order Value: " << GREEN << "Rs. " << setw(16) << right
                 << (orders.getCount() == 0 ? 0 : totalRevenue/orders.getCount()) << RESET << " |" << endl;
            cout << CYAN << "+-----------------------------------+" << RESET << endl;
        }
        cin.ignore(); cin.get();
    }

    void showAbout() {
        system("clear || cls");
        displayHeader("ABOUT SMARTSHOP");
        cout << "\n" << CYAN << "================================================" << RESET << endl;
        cout << CYAN << "         SMART SHOP (DSA VERSION)       " << RESET << endl;
        cout << CYAN << "================================================" << RESET << endl;
        cout << "    Version: 7.0 (Enhanced DSA)      " << endl;
        cout << "    Developer: Your Name             " << endl;
        cout << "    Created: 2024                    " << endl;
        cout << CYAN << "================================================" << RESET << endl;
        cout << "    DATA STRUCTURES USED:            " << endl;
        cout << "    => Linked Lists (Products)        " << endl;
        cout << "    => Arrays (Users, Orders)         " << endl;
        cout << "    => Stack (Shopping Cart)          " << endl;
        cout << "    => Queue (Orders)                 " << endl;
        cout << "    => Binary Tree (Categories)       " << endl;
        cout << CYAN << "================================================" << RESET << endl;    
        cout << "\n" << GREEN << "Default Admin Account:" << RESET << endl;
        cout << "Username: admin" << endl;
        cout << "Password: admin123" << endl;
        cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
        cin.ignore(); cin.get();
    }

    void viewProducts() {
        system("clear || cls");
        displayHeader("ALL PRODUCTS");
        if (products.getCount() == 0) cout << "\n" << RED << "No products available!\n" << RESET;
        else {
            cout << "\n" << GREEN << "Available Products (" << products.getCount() << "):\n" << RESET;
            products.displayAll();
        }
        cout << "\n" << YELLOW << "Press Enter to continue..." << RESET;
        cin.ignore(); cin.get();
    }

    void salesReports() {
        system("clear || cls");
        displayHeader("SALES REPORTS");
        double totalRevenue = orders.getTotalRevenue();
        cout << "\n" << GREEN << "SALES DASHBOARD" << RESET << endl;
        cout << CYAN << "+-----------------------------------+" << RESET << endl;
        cout << "| Total Revenue: " << GREEN << "Rs. " << setw(20) << right 
             << fixed << setprecision(2) << totalRevenue << RESET << " |" << endl;
        cout << "| Total Orders: " << setw(22) << right 
             << orders.getCount() << " |" << endl;
        cout << "| Avg. Order Value: " << GREEN << "Rs. " << setw(16) << right
             << (orders.getCount() == 0 ? 0 : totalRevenue/orders.getCount()) << RESET << " |" << endl;
        cout << CYAN << "+-----------------------------------+" << RESET << endl;
        cin.ignore(); cin.get();
    }

    void manageCustomers() {
        system("clear || cls");
        displayHeader("CUSTOMER MANAGEMENT");
        cout << "\n" << YELLOW << "Total Registered Users: " << users.getCount() << RESET << endl;
        cin.ignore(); cin.get();
    }

    void manageInventory() {
        system("clear || cls");
        displayHeader("INVENTORY MANAGEMENT");
        cout << "\n" << CYAN << "Current Inventory Status:" << RESET << endl;
        cout << "+-----------------------------------+" << endl;
        ProductNode* current = products.getHead();
        while (current != NULL) {
            cout << "| " << left << setw(20) << current->name 
                 << " | Stock: " << setw(4) << current->stock 
                 << " | Price: Rs." << setw(8) << current->price << " |" << endl;
            current = current->next;
        }
        cout << "+-----------------------------------+" << endl;
        cin.ignore(); cin.get();
    }
};
int main() {
    ECommerceSystem system;
    system.run();
   
    return 0;
}
