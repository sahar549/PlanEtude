import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';

export interface Filiere {
  id?: number;
  nom: string;
  code: string;
  niveau: string;
  created_by?: number;
  created_at?: string;
  updated_at?: string;
  createur?: {
    id: number;
    name: string;
    email: string;
  };
}

export interface FiliereResponse {
  message: string;
  filiere: Filiere;
}

@Injectable({
  providedIn: 'root'
})
export class FiliereService {
  private baseUrl = 'http://127.0.0.1:8000/api';

  constructor(private http: HttpClient) {}

  private getHeaders(): HttpHeaders {
    // Récupérer le token CSRF depuis les cookies si nécessaire
    return new HttpHeaders({
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    });
  }

  getAllFilieres(): Observable<Filiere[]> {
    return this.http.get<Filiere[]>(`${this.baseUrl}/filieres`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  getFiliere(id: number): Observable<Filiere> {
    return this.http.get<Filiere>(`${this.baseUrl}/filieres/${id}`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  createFiliere(filiere: Partial<Filiere>): Observable<FiliereResponse> {
    return this.http.post<FiliereResponse>(`${this.baseUrl}/filieres`, filiere, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  updateFiliere(id: number, filiere: Partial<Filiere>): Observable<FiliereResponse> {
    return this.http.put<FiliereResponse>(`${this.baseUrl}/filieres/${id}`, filiere, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }

  deleteFiliere(id: number): Observable<{message: string}> {
    return this.http.delete<{message: string}>(`${this.baseUrl}/filieres/${id}`, {
      headers: this.getHeaders(),
      withCredentials: false
    });
  }
}