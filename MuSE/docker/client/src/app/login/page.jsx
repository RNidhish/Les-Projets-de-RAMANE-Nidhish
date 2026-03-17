import React from 'react';
import { navigate } from '../../hooks/useNavigate';
import Login from '../../components/Login';

export default function LoginPage() {
  return <Login onNavigate={(view) => navigate(`/${view}`)} onLogin={() => navigate('/music')} />;
}