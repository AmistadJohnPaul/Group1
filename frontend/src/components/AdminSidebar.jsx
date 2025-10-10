// src/components/AdminSidebar.jsx
import React, { useState } from "react";
import { Link, useLocation } from "react-router-dom";
import "../styles/admin.css";

const AdminSidebar = () => {
  const [isOpen, setIsOpen] = useState(true);
  const location = useLocation();

  const toggleSidebar = () => setIsOpen(!isOpen);

  return (
    <aside className={`admin-sidebar ${isOpen ? "open" : "closed"}`}>
      {/* Sidebar Toggle Button for small screens */}
      <button className="sidebar-toggle" onClick={toggleSidebar}>
        {isOpen ? "«" : "»"}
      </button>

      {/* Sidebar Content */}
      <div className="sidebar-content">
        <h2 className="sidebar-logo">🛍️ Admin Panel</h2>

        <nav className="sidebar-nav">
          <ul>
            <li className={location.pathname === "/admin/dashboard" ? "active" : ""}>
              <Link to="/admin/dashboard">📊 Dashboard</Link>
            </li>
            <li className={location.pathname === "/admin/tshirts" ? "active" : ""}>
              <Link to="/admin/tshirts">👕 Manage T-Shirts</Link>
            </li>
            <li className={location.pathname === "/admin/orders" ? "active" : ""}>
              <Link to="/admin/orders">📦 Orders</Link>
            </li>
            <li className={location.pathname === "/admin/payments" ? "active" : ""}>
              <Link to="/admin/payments">💳 Payments</Link>
            </li>
          </ul>
        </nav>

        <div className="sidebar-footer">
          <button className="logout-btn">🚪 Logout</button>
        </div>
      </div>
    </aside>
  );
};

export default AdminSidebar;
