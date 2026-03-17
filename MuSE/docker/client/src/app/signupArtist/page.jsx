import React from 'react';
import { navigate } from '../../hooks/useNavigate';
import SignupArtist from '../../components/SignupArtist';

export default function SignupArtistPage() {
  return <SignupArtist onNavigate={(view) => navigate(`/${view}`)} onSignupComplete={() => navigate('/music')} />;
}