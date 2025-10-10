// src/components/Footer.jsx
import React from "react";
import { Link } from "react-router-dom";
import "../styles/footer.css";

const Footer = () => {
  return (
    <footer className="footer">
      <div className="footer-container">
        {/* --- Brand Section --- */}
        <div className="footer-section">
          <h3 className="footer-logo">👕 TeeShop</h3>
          <p className="footer-text">
            Your one-stop shop for stylish, comfortable t-shirts.  
            Explore, shop, and express yourself!
          </p>
        </div>

        {/* --- Quick Links --- */}
        <div className="footer-section">
          <h4>Quick Links</h4>
          <ul className="footer-links">
            <li><Link to="/">Home</Link></li>
            <li><Link to="/cart">Cart</Link></li>
            <li><Link to="/login">Login</Link></li>
          </ul>
        </div>

        {/* --- Contact Info --- */}
        <div className="footer-section">
          <h4>Contact Us</h4>
          <p>Email: support@teeshop.com</p>
          <p>Phone: +63 900 123 4567</p>

          <div className="social-icons">
            <a href="https://facebook.com" target="_blank" rel="noreferrer">
              <i className="fab fa-facebook"></i>
            </a>
            <a href="https://twitter.com" target="_blank" rel="noreferrer">
              <i className="fab fa-twitter"></i>
            </a>
            <a href="https://instagram.com" target="_blank" rel="noreferrer">
              <i className="fab fa-instagram"></i>
            </a>
          </div>
        </div>
      </div>

      <div className="footer-bottom">
        <p>© {new Date().getFullYear()} TeeShop. All Rights Reserved.</p>
      </div>
    </footer>
  );
};

export default Footer;
