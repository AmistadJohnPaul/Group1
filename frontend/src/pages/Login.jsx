// src/pages/Login.jsx
import React, { useState } from "react";
import { useNavigate } from "react-router-dom";
import "../styles/login.css"; // for external CSS

const Login = () => {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");

  const handleLogin = (e) => {
    e.preventDefault();

    // Temporary login simulation
    if (email === "admin@example.com" && password === "admin123") {
      alert("✅ Login successful! Redirecting to home...");
      navigate("/home");
    } else {
      setError("Invalid email or password.");
    }
  };

  return (
    <div className="login-container">
      <div className="login-card">
        <h2 className="login-title">👕 Login to Your Account</h2>
        {error && <p className="error-message">{error}</p>}

        <form onSubmit={handleLogin}>
          <div className="form-group">
            <label>Email Address</label>
            <input
              type="email"
              placeholder="Enter your email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
          </div>

          <div className="form-group">
            <label>Password</label>
            <input
              type="password"
              placeholder="Enter your password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              required
            />
          </div>

          <button type="submit" className="btn-login">
            Login
          </button>
        </form>

        <p className="extra-links">
          Don’t have an account?{" "}
          <span onClick={() => navigate("/register")} className="link">
            Register here
          </span>
        </p>

        <p className="extra-links">
          <span onClick={() => navigate("/forgot-password")} className="link">
            Forgot Password?
          </span>
        </p>
      </div>
    </div>
  );
};

export default Login;
