#!/bin/bash

# Multi-Tenant E-Commerce API Test Script
# This script tests the core API endpoints

API_URL="http://localhost:8000/api"
CENTRAL_API_URL="http://localhost:8000/api/central"

echo "================================"
echo "Multi-Tenant E-Commerce API Tests"
echo "================================"
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Test 1: Create Tenant
echo -e "${YELLOW}Test 1: Creating a new tenant...${NC}"
TENANT_RESPONSE=$(curl -s -X POST "$CENTRAL_API_URL/tenants" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Store",
    "subdomain": "teststore",
    "email": "admin@teststore.com",
    "plan": "premium"
  }')

echo "$TENANT_RESPONSE" | jq '.'

if echo "$TENANT_RESPONSE" | jq -e '.tenant.id' > /dev/null; then
  echo -e "${GREEN}✓ Tenant created successfully${NC}"
  TENANT_ID=$(echo "$TENANT_RESPONSE" | jq -r '.tenant.id')
else
  echo -e "${RED}✗ Failed to create tenant${NC}"
fi
echo ""

# Test 2: List Tenants
echo -e "${YELLOW}Test 2: Listing all tenants...${NC}"
TENANTS_LIST=$(curl -s -X GET "$CENTRAL_API_URL/tenants")
echo "$TENANTS_LIST" | jq '.'

if echo "$TENANTS_LIST" | jq -e '.data' > /dev/null; then
  echo -e "${GREEN}✓ Tenants listed successfully${NC}"
else
  echo -e "${RED}✗ Failed to list tenants${NC}"
fi
echo ""

# Test 3: Get Products (should work with tenant context)
echo -e "${YELLOW}Test 3: Getting products from tenant store...${NC}"
PRODUCTS=$(curl -s -X GET "$API_URL/products" \
  -H "Host: teststore.localhost")
echo "$PRODUCTS" | jq '.'

if echo "$PRODUCTS" | jq -e '.data' > /dev/null; then
  echo -e "${GREEN}✓ Products endpoint accessible${NC}"
else
  echo -e "${RED}✗ Failed to access products${NC}"
fi
echo ""

# Test 4: Get Categories
echo -e "${YELLOW}Test 4: Getting categories from tenant store...${NC}"
CATEGORIES=$(curl -s -X GET "$API_URL/categories" \
  -H "Host: teststore.localhost")
echo "$CATEGORIES" | jq '.'

if [ ! -z "$CATEGORIES" ]; then
  echo -e "${GREEN}✓ Categories endpoint accessible${NC}"
else
  echo -e "${RED}✗ Failed to access categories${NC}"
fi
echo ""

# Test 5: Customer Registration
echo -e "${YELLOW}Test 5: Testing customer registration...${NC}"
REGISTER_RESPONSE=$(curl -s -X POST "$API_URL/auth/customer/register" \
  -H "Host: teststore.localhost" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }')

echo "$REGISTER_RESPONSE" | jq '.'

if echo "$REGISTER_RESPONSE" | jq -e '.token' > /dev/null; then
  echo -e "${GREEN}✓ Customer registration successful${NC}"
  CUSTOMER_TOKEN=$(echo "$REGISTER_RESPONSE" | jq -r '.token')
else
  echo -e "${RED}✗ Customer registration failed${NC}"
fi
echo ""

# Test 6: Customer Login
echo -e "${YELLOW}Test 6: Testing customer login...${NC}"
LOGIN_RESPONSE=$(curl -s -X POST "$API_URL/auth/customer/login" \
  -H "Host: teststore.localhost" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }')

echo "$LOGIN_RESPONSE" | jq '.'

if echo "$LOGIN_RESPONSE" | jq -e '.token' > /dev/null; then
  echo -e "${GREEN}✓ Customer login successful${NC}"
else
  echo -e "${RED}✗ Customer login failed${NC}"
fi
echo ""

# Test 7: Get Current User
if [ ! -z "$CUSTOMER_TOKEN" ]; then
  echo -e "${YELLOW}Test 7: Getting current user info...${NC}"
  ME_RESPONSE=$(curl -s -X GET "$API_URL/auth/me" \
    -H "Host: teststore.localhost" \
    -H "Authorization: Bearer $CUSTOMER_TOKEN")
  
  echo "$ME_RESPONSE" | jq '.'
  
  if echo "$ME_RESPONSE" | jq -e '.id' > /dev/null; then
    echo -e "${GREEN}✓ User info retrieved successfully${NC}"
  else
    echo -e "${RED}✗ Failed to get user info${NC}"
  fi
  echo ""
fi

echo "================================"
echo "Test Summary"
echo "================================"
echo "All basic API endpoints have been tested."
echo "Check the output above for any failures."
echo ""
echo "Note: Some tests may fail if:"
echo "  - Laravel server is not running"
echo "  - Database is not configured"
echo "  - Migrations have not been run"
echo ""
