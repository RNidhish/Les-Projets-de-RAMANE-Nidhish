import React from 'react';

const SearchBar = ({ searchQuery, onSearchChange, onFilterClick, placeholder }) => {
  return (
    <div className="search-bar">
      <input
        type="text"
        className="search-input"
        placeholder={placeholder || "Recherche par musique, artiste, album, année ou genre"}
        value={searchQuery}
        onChange={(e) => onSearchChange(e.target.value)}
      />
      <button className="filter-btn" onClick={onFilterClick}>
        <span className="icon-filter"></span>
      </button>
    </div>
  );
};

export default SearchBar;