import { ComponentFixture, TestBed } from '@angular/core/testing';

import { PlanEtudeList } from './plan-etude-list';

describe('PlanEtudeList', () => {
  let component: PlanEtudeList;
  let fixture: ComponentFixture<PlanEtudeList>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [PlanEtudeList]
    })
    .compileComponents();

    fixture = TestBed.createComponent(PlanEtudeList);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
