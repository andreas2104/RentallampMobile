# LampRental Application: Build Guide from Scratch

This guide explains how to recreate the LampRental application, covering both the Symfony/API Platform backend and the Nuxt 3 frontend.

## 🏗️ Technology Stack
- **Backend**: Symfony 7.4 (PHP 8.2+), API Platform 4.2, LexikJWT (Authentication), NelmioCors.
- **Frontend**: Nuxt 4.3 (Vue 3), Vanilla CSS for custom premium aesthetics.

---

## 🛠️ Step 1: Backend Setup (Symfony)

### 1.1 Project Initialization
Install necessary packages via Composer:
```bash
composer create-project symfony/skeleton back
cd back
composer require api-platform/symfony lexik/jwt-authentication-bundle nelmio/cors-bundle doctrine/orm symfony/security-bundle symfony/validator
composer require --dev symfony/maker-bundle
```

### 1.2 Database & JWT Configuration
1. Configure `.env` with your database credentials.
2. Generate JWT keys:
   ```bash
   php bin/console lexik:jwt:generate-keypair
   ```
3. Update `config/packages/security.yaml` to handle JWT authentication and define access control.

### 1.3 Entity Creation (`User` & `Customer`)
Create entities using `make:entity`.

#### **User Entity (`src/Entity/User.php`)**
- Implement `UserInterface` and `PasswordAuthenticatedUserInterface`.
- Add `email`, `roles`, and `password` fields.
- Use `#[ApiResource]` to expose operations: `Post` (register), `Get`, `GetCollection`, `Patch` (change password).
- **Security**: Admins see all users; regular users see/edit only themselves.

#### **Customer Entity (`src/Entity/Customer.php`)**
- Fields: `name`, `contact`.
- **Constraint**: `contact` should be at least 10 characters.
- **Security**: Relax security to `ROLE_USER` for CRUD operations so authenticated users can manage their clients.

### 1.4 Password Hashing Pattern
To handle password hashing automatically during API requests, create a **State Processor**:
1. Create `src/State/UserPasswordHasher.php`.
2. Inject `UserPasswordHasherInterface`.
3. In `process()`, if the data is a `User` and has a plain password, hash it before persisting.
4. Link this processor to the `User` entity's `Post` and `Patch` operations.

---

## 🎨 Step 2: Frontend Setup (Nuxt 3)

### 2.1 Initialization
```bash
npx nuxi@latest init front
cd front
pnpm install
```

### 2.2 Configuration
1. **`.env`**: Set `NUXT_PUBLIC_API_BASE=http://localhost:8000`.
2. **`nuxt.config.ts`**: Configure runtimeConfig and global head links (e.g., Google Fonts).

### 2.3 Layout & Navigation Design
Create a **Sidebar + Top Header** layout in `app/layouts/default.vue`.

- **Sidebar**: Fixed on the left. Contains the "LampRental" brand and vertical navigation links (📊 Dashboard, 👥 Customers, 👤 Users).
- **Top Header**: Handles profile info and Logout button (top right).
- **Responsive**: Use `@media` queries to collapse the sidebar on mobile.

### 2.4 Authentication Flow
1. **Middleware (`app/middleware/auth.global.ts`)**: Checks `localStorage` for a token. Redirects to `/user/login` if missing, or `/dashboard` if logged in and trying to access login pages.
2. **Login/Register Pages**: Use `$fetch` to interact with Symfony's `/api/login_check` and `/api/users`.

---

## 🔧 Step 3: Core Features Explanation

### 3.1 Customer CRUD (`app/pages/customers.vue`)
- Uses a reactive list and a modal for Create/Edit.
- **Key Fix**: Ensure `Accept: application/ld+json` and `Content-Type: application/ld+json` headers are sent.
- DELETE requests only need the ID and Bearer token.

### 3.2 User Management & Password Change (`app/pages/users.vue`)
- List users based on what the API returns (filtered by role).
- **Change Password**: Uses a `PATCH` request with `Content-Type: application/merge-patch+json`.
- Uses the `UserPasswordHasher` on the backend to encrypt the new password.

---

## 🚀 Common Issues & Fixes
- **Duplicate Attributes**: Avoid multiple `#[ApiResource]` tags on the same entity; it confuses API Platform.
- **Security Defaults**: API Platform 4 defaults to strict security. Always explicitly define `security` on individual operations if you want fine-grained control (e.g., `is_granted('ROLE_USER')`).
- **CORS**: Ensure `nelmio_cors.yaml` allows your frontend origin and headers like `Authorization`.

---

*Handcrafted for LampRental by Antigravity AI.*
