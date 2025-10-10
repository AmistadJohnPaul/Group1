// src/components/ProductCard.jsx
import React from "react";
import { useNavigate } from "react-router-dom";
import "../styles/product.css";

const ProductCard = ({ product, addToCart }) => {
  const navigate = useNavigate();

  const handleViewDetails = () => {
    navigate(`/tshirt/${product.id}`); // navigate to TShirtDetail.jsx
  };

  return (
    <div className="product-card">
      <div className="product-image-container">
        <img
          src={product.image_url}
          alt={product.name}
          className="product-image"
        />
      </div>

      <div className="product-info">
        <h3 className="product-name">{product.name}</h3>
        <p className="product-size">Size: {product.size}</p>
        <p className="product-price">₱{product.price}</p>

        <div className="product-buttons">
          <button className="btn-details" onClick={handleViewDetails}>
            View Details
          </button>
          <button className="btn-add" onClick={() => addToCart(product)}>
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  );
};

export default ProductCard;
