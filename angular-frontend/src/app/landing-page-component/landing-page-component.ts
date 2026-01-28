import { Component } from '@angular/core';
import { Router, RouterLink, RouterModule } from '@angular/router';
import { PageTitleComponent } from '../shared/components/page-title/page-title';

@Component({
  selector: 'app-landing-page',
  imports: [RouterModule, PageTitleComponent, RouterLink],
  standalone: true,
  templateUrl: './landing-page-component.html',
  styleUrl: './landing-page-component.css'
})
export class LandingPageComponent {

}
