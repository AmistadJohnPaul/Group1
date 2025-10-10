// src/pages/ForgotPassword.jsx
import React, { useState } from "react";
import { useNavigate } from "react-router-dom";
import "../styles/forgotpassword.css"; // use external CSS (no Tailwind)

const ForgotPassword = () => {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [message, setMessage] = useState("");
  const [error, setError] = useState("");

  const handleSubmit = (e) => {
    e.preventDefault();

    if (!email) {
      setError("Please enter your email address.");
      setMessage("");
      return;
    }

    // Simulate email sending (replace later with API)
    setTimeout(() => {
      setError("");
      setMessage(
        `📧 A password reset link has been sent to ${email}. Please check your inbox.`
      );
    }, 1000);
  };

  return (
    <div className="forgot-container">
      <div className="forgot-card">
        <h2 className="forgot-title">🔑 Forgot Password</h2>

        {error && <p className="error-message">{error}</p>}
        {message && <p className="success-message">{message}</p>}

        <form onSubmit={handleSubmit}>
          <div className="form-group">
            <label>Email Address</label>
            <input
              type="email"
              placeholder="Enter your registered email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
          </div>

          <button type="submit" className="btn-forgot">
            Send Reset Link
          </button>
        </form>

        <p className="extra-links">
          Remembered your password?{" "}
          <span onClick={() => navigate("/login")} className="link">
            Go back to Login
          </span>
        </p>
      </div>
    </div>
  );
};

export default ForgotPassword;
