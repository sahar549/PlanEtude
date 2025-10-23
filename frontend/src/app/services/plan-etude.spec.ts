import { TestBed } from '@angular/core/testing';

import { PlanEtude } from './plan-etude';

describe('PlanEtude', () => {
  let service: PlanEtude;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(PlanEtude);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
