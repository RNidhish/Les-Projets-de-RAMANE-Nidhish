import React from 'react';
import { like } from '../data/like'
import { getMusiqueDetail, getMusiques } from '../data/api';
import api from '../data/api'



const LikeButton = ({ isFavorite, onToggle, likeCount, size = 'normal', className = '' , id}) => {
  return (
    <div className={`like-button-container ${className}`}>
      <button 
        className={`favorite-btn size-${size} ${isFavorite ? 'active' : ''}`}
        onClick={(e) => {
          e.stopPropagation();
          onToggle();
          onClick=(like(id, ))
        }}
      >
        <span className="icon-heart"></span>
      </button>
      {likeCount !== undefined && likeCount !== null && likeCount > 0 && (
        <span className={`like-count size-${size}`}>
          {likeCount.toLocaleString()}
        </span>
      )}
    </div>
  );
};

export default LikeButton;