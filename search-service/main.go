package main

import (
	"database/sql"
	"encoding/json"
	"fmt"
	"log"
	"net/http"
	"os"

	_ "github.com/go-sql-driver/mysql"
)

type Product struct {
	ID          int     `json:"id"`
	Name        string  `json:"name"`
	Description string  `json:"description"`
	Price       float64 `json:"price"`
	Category    string  `json:"category"`
	ImageUrl    string  `json:"image_url"`
}

var db *sql.DB

func getDSN() string {
	if os.Getenv("MYSQLHOST") != "" {
		return fmt.Sprintf("%s:%s@tcp(%s:%s)/%s",
			os.Getenv("MYSQLUSER"),
			os.Getenv("MYSQLPASSWORD"),
			os.Getenv("MYSQLHOST"),
			os.Getenv("MYSQLPORT"),
			os.Getenv("MYSQLDATABASE"),
		)
	}
	return "root:@tcp(127.0.0.1:3306)/nexusengine"
}

func main() {
	var err error
	dsn := getDSN()
	db, err = sql.Open("mysql", dsn)
	if err != nil {
		log.Fatal("Error connecting to database:", err)
	}
	defer db.Close()

	if err = db.Ping(); err != nil {
		log.Fatal("Database ping failed:", err)
	}
	fmt.Println("Connected to MySQL database!")

	http.HandleFunc("/api/search", searchHandler)

	port := os.Getenv("PORT")
	if port == "" {
		port = "8080"
	}

	fmt.Printf("🚀 Golang Search Microservice running on port %s...\n", port)
	log.Fatal(http.ListenAndServe(":"+port, nil))
}

func searchHandler(w http.ResponseWriter, r *http.Request) {
	// Add CORS headers so Vue can query this directly
	w.Header().Set("Access-Control-Allow-Origin", "*")
	w.Header().Set("Content-Type", "application/json")

	query := r.URL.Query().Get("q")
	if query == "" {
		json.NewEncoder(w).Encode([]Product{})
		return
	}

	searchQuery := "%" + query + "%"
	rows, err := db.Query("SELECT id, name, description, price, category, image_url FROM products WHERE name LIKE ? OR description LIKE ? OR category LIKE ? LIMIT 20", searchQuery, searchQuery, searchQuery)
	if err != nil {
		http.Error(w, err.Error(), http.StatusInternalServerError)
		return
	}
	defer rows.Close()

	var products []Product
	for rows.Next() {
		var p Product
		var desc, img sql.NullString
		if err := rows.Scan(&p.ID, &p.Name, &desc, &p.Price, &p.Category, &img); err != nil {
			log.Println("Scan error:", err)
			continue
		}
		if desc.Valid {
			p.Description = desc.String
		}
		if img.Valid {
			p.ImageUrl = img.String
		}
		products = append(products, p)
	}

	if products == nil {
		products = []Product{}
	}

	json.NewEncoder(w).Encode(products)
}
