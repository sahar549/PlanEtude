import { TestBed } from '@angular/core/testing';

import { Filiere } from './filiere.service';

describe('Filiere', () => {
  let service: Filiere;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(Filiere);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
