import React from 'react';
import { navigate } from '../../hooks/useNavigate';
import Signup from '../../components/Signup';

export default function SignupPage() {
  return <Signup onNavigate={(view) => navigate(`/${view}`)} onSignupComplete={() => navigate('/music')} />;
}