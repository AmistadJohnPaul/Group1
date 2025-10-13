// src/pages/Home.jsx
import React, { useEffect, useState, useContext } from "react";
import "../styles/home.css"; // make sure your CSS file exists

const Home = () => {
  const [tshirts, setTshirts] = useState([]);
  const [filtered, setFiltered] = useState([]);
  const [search, setSearch] = useState("");


  // Sample t-shirt data (replace later with API call)
  useEffect(() => {
    const sampleTshirts = [
      {
        id: 1,
        name: "Classic White Tee",
        description: "Comfortable cotton t-shirt for everyday wear.",
        price: 499,
        size: "M",
        image_url: "https://via.placeholder.com/200x200?text=White+Tee",
      },
      {
        id: 2,
        name: "Black Street Tee",
        description: "Stylish black t-shirt for casual outings.",
        price: 599,
        size: "L",
        image_url: "https://via.placeholder.com/200x200?text=Black+Tee",
      },
      {
        id: 3,
        name: "Red Sport Tee",
        description: "Lightweight and breathable for active days.",
        price: 699,
        size: "S",
        image_url: "https://via.placeholder.com/200x200?text=Red+Tee",
      },
    ];
    setTshirts(sampleTshirts);
    setFiltered(sampleTshirts);
  }, []);

  // Filter based on search text
  useEffect(() => {
    const result = tshirts.filter((t) =>
      t.name.toLowerCase().includes(search.toLowerCase())
    );
    setFiltered(result);
  }, [search, tshirts]);


  return (
    <div className="home-container">
      <h1 className="page-title">🛍️ T-Shirt Collection</h1>

      {/* Search Bar */}
      <div className="search-bar">
        <input
          type="text"
          placeholder="Search t-shirts..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="search-input"
        />
      </div>

   
    </div>
  );
};

export default Home;
