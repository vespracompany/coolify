import { Navigate, Route, Routes } from 'react-router-dom';
import { ApplicationsList } from './pages/ApplicationsList';

export function App() {
  return (
    <Routes>
      <Route path="/" element={<ApplicationsList />} />
      <Route path="/applications" element={<ApplicationsList />} />
      <Route path="*" element={<Navigate to="/" replace />} />
    </Routes>
  );
}
