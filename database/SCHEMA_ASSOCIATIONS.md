# ElectroStock - Schéma MySQL et associations

## Base de données

- **Nom** : `electrostock`
- **Moteur** : InnoDB (clés étrangères supportées)
- **Encodage** : utf8mb4

## Tables

| Table | Rôle |
|-------|------|
| `categories` | Catégories de produits (Smartphones, Laptops, …) |
| `brands` | Marques (Samsung, Apple, …) |
| `products` | Produits en stock avec prix et seuil d’alerte |
| `sales` | Ventes enregistrées par le gérant |
| `sale_items` | Lignes de chaque vente (produit + quantité + profit) |

## Diagramme des associations

```mermaid
erDiagram
    categories ||--o{ products : "contient"
    brands ||--o{ products : "fabrique"
    sales ||--|{ sale_items : "compose"
    products ||--o{ sale_items : "vendu dans"

    categories {
        bigint id PK
        string name UK
        text description
    }

    brands {
        bigint id PK
        string name UK
        text description
    }

    products {
        bigint id PK
        bigint category_id FK
        bigint brand_id FK
        string name
        string sku UK
        decimal cost_price
        decimal sale_price
        int stock_quantity
        int low_stock_threshold
    }

    sales {
        bigint id PK
        string reference UK
        datetime sold_at
        decimal total_amount
        decimal total_profit
    }

    sale_items {
        bigint id PK
        bigint sale_id FK
        bigint product_id FK
        int quantity
        decimal unit_cost_price
        decimal unit_sale_price
        decimal line_total
        decimal line_profit
    }
```

## Cardinalités (associations)

| Association | Type | Règle SQL |
|-------------|------|-----------|
| Category → Product | **1,N** | Un produit appartient à **une** catégorie ; une catégorie a **plusieurs** produits |
| Brand → Product | **1,N** | Un produit a **une** marque ; une marque a **plusieurs** produits |
| Sale → SaleItem | **1,N** | Une vente contient **plusieurs** lignes ; chaque ligne appartient à **une** vente |
| Product → SaleItem | **1,N** | Un produit peut apparaître dans **plusieurs** lignes de vente |

## Clés étrangères

```
products.category_id  →  categories.id   (ON UPDATE CASCADE, ON DELETE RESTRICT)
products.brand_id     →  brands.id       (ON UPDATE CASCADE, ON DELETE RESTRICT)
sale_items.sale_id    →  sales.id        (ON DELETE CASCADE)
sale_items.product_id →  products.id     (ON UPDATE CASCADE, ON DELETE RESTRICT)
```

### Signification

- **RESTRICT** : impossible de supprimer une catégorie/marque/produit s’il est encore utilisé.
- **CASCADE** (sur `sale_items.sale_id`) : si une vente est supprimée, ses lignes sont supprimées aussi.
- **CASCADE** (UPDATE) : si l’id parent change (rare), les enfants suivent.

## Formules métier

- **Profit ligne** : `(unit_sale_price - unit_cost_price) × quantity`
- **Stock** : diminué automatiquement à chaque vente (`products.stock_quantity`)
- **Alerte stock bas** : `stock_quantity <= low_stock_threshold`

## Import dans XAMPP (phpMyAdmin)

1. Démarrer **Apache** et **MySQL** dans XAMPP.
2. Ouvrir http://localhost/phpmyadmin
3. Onglet **Importer**
4. Choisir le fichier : `database/electrostock_mysql.sql`
5. Cliquer **Exécuter**

## Ligne de commande (alternative)

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root < "C:\Users\Lenovo\Documents\projet PFA cursor\electrostock-manager-v8\database\electrostock_mysql.sql"
```

## Configuration Laravel (.env)

```env
DB_DATABASE=electrostock
DB_USERNAME=root
DB_PASSWORD=
```
