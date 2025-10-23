import { ComponentFixture, TestBed } from '@angular/core/testing';

import { PlanEtudeDetail } from './plan-etude-detail';

describe('PlanEtudeDetail', () => {
  let component: PlanEtudeDetail;
  let fixture: ComponentFixture<PlanEtudeDetail>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [PlanEtudeDetail]
    })
    .compileComponents();

    fixture = TestBed.createComponent(PlanEtudeDetail);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
