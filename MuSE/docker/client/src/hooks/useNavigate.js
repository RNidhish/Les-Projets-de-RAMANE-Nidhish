// navigate function to change URL without full page reload

export const navigate = (path) => {
  window.history.pushState({}, '', path);
  window.dispatchEvent(new PopStateEvent('popstate'));
};

export const useNavigate = () => {
  return navigate;
};

// get URL parameters
export const useParams = () => {
  const path = window.location.pathname;
  const parts = path.split('/').filter(Boolean);
  
  // Return params based on current route structure
  if (parts.length === 2) {
    return { id: parts[1] };
  }
  
  return {};
};