# GadaiSuper Pawn Service Application - Implementation Plan

## Step 1: Database Setup
- [ ] Update User model and migration to include role field
- [ ] Create Service model and migration
- [ ] Create PawnApplication model and migration (with soft deletes)
- [ ] Create Appraisal model and migration
- [ ] Create Loan model and migration (with soft deletes)
- [ ] Create Payment model and migration
- [ ] Create Collateral model and migration

## Step 2: Authentication
- [ ] Create AuthController for login, register, logout
- [ ] Create login and register Blade views
- [ ] Set up session-based authentication

## Step 3: User Roles & Middleware
- [ ] Create middleware for role-based access (Admin, Officer, User)
- [ ] Update User model to handle roles

## Step 4: Dashboard
- [ ] Create DashboardController with role-specific dashboards
- [ ] Display statistics based on user role

## Step 5: Services CRUD
- [ ] Create ServiceController with index, create, store, edit, update, destroy methods
- [ ] Blade views for listing and managing services

## Step 6: Pawn Applications
- [ ] Create PawnApplicationController for users to submit applications
- [ ] Views for submission and status tracking
- [ ] Officers can view and manage applications

## Step 7: Appraisal
- [ ] Create AppraisalController for officers to appraise items
- [ ] Link to pawn applications

## Step 8: Loan Management
- [ ] Create LoanController for creating loans after approval
- [ ] Manage loan details and status

## Step 9: Payment Management
- [ ] Create PaymentController for recording payments
- [ ] Track payment status

## Step 10: Collateral Management
- [ ] Create CollateralController for managing collateral details

## Step 11: File Upload
- [ ] Implement image upload for pawn items using Laravel Storage

## Step 12: Export Data
- [ ] Use maatwebsite/excel to export pawn application data

## Followup Steps
- [ ] Run migrations after creating them
- [ ] Test authentication and role access
- [ ] Implement file upload and storage configuration
- [ ] Test export functionality
