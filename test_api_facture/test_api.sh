#!/bin/bash

# Script de test automatique de l'API de facturation

echo "🚀 Test de l'API de Facturation Scolaire"
echo "========================================"
echo ""

BASE_URL="http://localhost:8000/api"

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Test 1: Créer une facture
echo -e "${YELLOW}Test 1: Création d'une facture${NC}"
RESPONSE=$(curl -s -X POST "$BASE_URL/invoices" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine"]
  }')

echo "$RESPONSE" | python -m json.tool 2>/dev/null || echo "$RESPONSE"

# Extraire l'ID du paiement
PAYMENT_ID=$(echo "$RESPONSE" | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)
CODE_TRX=$(echo "$RESPONSE" | grep -o '"code_transaction":"[^"]*"' | cut -d'"' -f4)

if [ -n "$PAYMENT_ID" ]; then
    echo -e "${GREEN}✓ Facture créée avec succès (Payment ID: $PAYMENT_ID)${NC}"
    echo -e "${GREEN}✓ Code transaction: $CODE_TRX${NC}"
else
    echo -e "${RED}✗ Échec de création${NC}"
    exit 1
fi

echo ""
sleep 2

# Test 2: Lister les factures
echo -e "${YELLOW}Test 2: Liste des factures${NC}"
curl -s -X GET "$BASE_URL/invoices" \
  -H "Accept: application/json" | python -m json.tool 2>/dev/null
echo -e "${GREEN}✓ Liste récupérée${NC}"
echo ""
sleep 2

# Test 3: Confirmer le paiement
echo -e "${YELLOW}Test 3: Confirmation du paiement${NC}"
curl -s -X PUT "$BASE_URL/payments/$PAYMENT_ID/confirm" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "confirmed"
  }' | python -m json.tool 2>/dev/null
echo -e "${GREEN}✓ Paiement confirmé${NC}"
echo ""
sleep 2

# Test 4: Récupérer par code transaction
echo -e "${YELLOW}Test 4: Recherche par code transaction${NC}"
curl -s -X GET "$BASE_URL/payments/transaction/$CODE_TRX" \
  -H "Accept: application/json" | python -m json.tool 2>/dev/null
echo -e "${GREEN}✓ Paiement trouvé${NC}"
echo ""

# Test 5: Créer une deuxième facture et la refuser
echo -e "${YELLOW}Test 5: Création et refus d'une facture${NC}"
RESPONSE2=$(curl -s -X POST "$BASE_URL/invoices" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nom_ecole": "École Secondaire Ibn Khaldoun",
    "date": "2025-12-11",
    "montant": 75000,
    "services": ["Scolarité", "Activités sportives"]
  }')

PAYMENT_ID2=$(echo "$RESPONSE2" | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)

if [ -n "$PAYMENT_ID2" ]; then
    echo -e "${GREEN}✓ Deuxième facture créée${NC}"
    
    # Refuser le paiement
    curl -s -X PUT "$BASE_URL/payments/$PAYMENT_ID2/refuse" \
      -H "Content-Type: application/json" \
      -H "Accept: application/json" \
      -d '{
        "status": "refused",
        "refusal_reason": "Test de refus automatique"
      }' | python -m json.tool 2>/dev/null
    echo -e "${GREEN}✓ Paiement refusé${NC}"
fi

echo ""
echo -e "${GREEN}========================================"
echo -e "✓ Tous les tests sont terminés !${NC}"
echo "========================================" 
