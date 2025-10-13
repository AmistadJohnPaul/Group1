/**
 * ==========================================
 * ADMIN DASHBOARD SCRIPT
 * File: resources/js/admin.js
 * Description: Handles sidebar toggling,
 * table interactions, and button actions
 * ==========================================
 */

// 🧩 Sidebar Toggle (for smaller screens)
document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.querySelector(".admin-sidebar");
  const toggleBtn = document.querySelector(".sidebar-toggle");

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("active");
    });
  }

  // 🧮 Highlight Active Navigation Link
  const navLinks = document.querySelectorAll(".admin-sidebar ul li a");
  const currentUrl = window.location.pathname;

  navLinks.forEach((link) => {
    if (link.href.includes(currentUrl)) {
      link.classList.add("active");
    }
  });

  // 🗑️ Delete Confirmation Alert
  const deleteButtons = document.querySelectorAll(".btn-delete");
  deleteButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const confirmed = confirm("Are you sure you want to delete this item?");
      if (!confirmed) e.preventDefault();
    });
  });

  // ✏️ Edit Button Feedback
  const editButtons = document.querySelectorAll(".btn-edit");
  editButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      alert("Edit mode activated for this record!");
    });
  });

  // ✅ Add Button Confirmation
  const addButton = document.querySelector(".btn-add");
  if (addButton) {
    addButton.addEventListener("click", () => {
      alert("You can now add a new record!");
    });
  }
});
