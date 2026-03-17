import React from 'react';

const LoadMoreButton = ({ loading, hasMore, onLoadMore }) => {
  if (!hasMore) return null;

  return (
    <div className="load-more-container">
      <button 
        className="load-more-btn"
        onClick={onLoadMore}
        disabled={loading}
      >
        {loading ? 'Chargement...' : 'Voir plus'}
      </button>
    </div>
  );
};

export default LoadMoreButton;