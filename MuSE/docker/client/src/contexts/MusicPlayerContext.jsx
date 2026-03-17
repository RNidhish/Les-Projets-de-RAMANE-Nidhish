import React, { createContext, useRef, useState, useEffect, useCallback, useMemo } from 'react';
import sampleAudio from '../assets/audio/sample.mp3';

const defaultMusicPlayerContext = {
  currentTrack: null,
  isPlaying: false,
  currentTime: 0,
  duration: 0,
  volume: 1,
  isOpen: false,
  setTrack: () => {},
  playTrack: () => {},
  pauseTrack: () => {},
  togglePlayPause: () => {},
  seekTo: () => {},
  changeVolume: () => {},
  togglePlayer: () => {},
  openPlayer: () => {},
  closePlayer: () => {},
};

export const MusicPlayerContext = createContext(defaultMusicPlayerContext);

export const MusicPlayerProvider = ({ children }) => {
  const audioRef = useRef(new Audio(sampleAudio));
  const currentTrackRef = useRef(null);
  const [currentTrack, setCurrentTrack] = useState(null);
  const [isPlaying, setIsPlaying] = useState(false);
  const [currentTime, setCurrentTime] = useState(0);
  const [duration, setDuration] = useState(0);
  const [volume, setVolume] = useState(1);
  const [isOpen, setIsOpen] = useState(false);

  // Mettre à jour currentTime quand l'audio avance
  useEffect(() => {
    const audio = audioRef.current;
    const handleTimeUpdate = () => setCurrentTime(audio.currentTime);
    const handleLoadedMetadata = () => setDuration(audio.duration);
    const handleEnded = () => setIsPlaying(false);

    audio.addEventListener('timeupdate', handleTimeUpdate);
    audio.addEventListener('loadedmetadata', handleLoadedMetadata);
    audio.addEventListener('ended', handleEnded);

    return () => {
      audio.removeEventListener('timeupdate', handleTimeUpdate);
      audio.removeEventListener('loadedmetadata', handleLoadedMetadata);
      audio.removeEventListener('ended', handleEnded);
    };
  }, []);

  useEffect(() => {
    currentTrackRef.current = currentTrack;
  }, [currentTrack]);

  const openPlayer = useCallback(() => setIsOpen(true), []);
  const closePlayer = useCallback(() => setIsOpen(false), []);
  const togglePlayer = useCallback(() => setIsOpen((prev) => !prev), []);

  const setTrack = useCallback((track, { open = false } = {}) => {
    const audio = audioRef.current;
    const previousTrack = currentTrackRef.current;
    const normalizedTrack = {
      ...track,
      audioUrl: track.audioUrl || sampleAudio,
    };
    const isNewTrack = !previousTrack || previousTrack.id !== normalizedTrack.id || audio.src !== normalizedTrack.audioUrl;

    if (isNewTrack) {
      audio.pause();
      audio.src = normalizedTrack.audioUrl;
      audio.load();
      setCurrentTime(0);
      setDuration(0);
    }

    setCurrentTrack(normalizedTrack);
    setIsPlaying(false);

    if (open) {
      openPlayer();
    }
  }, [openPlayer]);

  const playTrack = useCallback((track) => {
    const audio = audioRef.current;

    setTrack(track, { open: true });
    audio.play().catch(err => console.error('Erreur lecture:', err));
    setIsPlaying(true);
  }, [setTrack]);

  const pauseTrack = useCallback(() => {
    audioRef.current.pause();
    setIsPlaying(false);
  }, []);

  const togglePlayPause = useCallback(() => {
    if (isPlaying) {
      pauseTrack();
    } else if (currentTrack) {
      audioRef.current.play().catch(err => console.error('Erreur lecture:', err));
      setIsPlaying(true);
    }
  }, [isPlaying, currentTrack, pauseTrack]);

  const seekTo = useCallback((time) => {
    audioRef.current.currentTime = time;
    setCurrentTime(time);
  }, []);

  const changeVolume = useCallback((newVolume) => {
    audioRef.current.volume = newVolume;
    setVolume(newVolume);
  }, []);

  useEffect(() => {
    audioRef.current.volume = volume;
  }, [volume]);

  const contextValue = useMemo(() => ({
    currentTrack,
    isPlaying,
    currentTime,
    duration,
    volume,
    isOpen,
    setTrack,
    playTrack,
    pauseTrack,
    togglePlayPause,
    seekTo,
    changeVolume,
    togglePlayer,
    openPlayer,
    closePlayer,
  }), [currentTrack, isPlaying, currentTime, duration, volume, isOpen, setTrack, playTrack, pauseTrack, togglePlayPause, seekTo, changeVolume, togglePlayer, openPlayer, closePlayer]);

  return (
    <MusicPlayerContext.Provider value={contextValue}>
      {children}
    </MusicPlayerContext.Provider>
  );
};