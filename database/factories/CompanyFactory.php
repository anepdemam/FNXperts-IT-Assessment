<?php
 
 namespace Database\Factories;
 
 use Illuminate\Database\Eloquent\Factories\Factory;
 
 /**
  * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
  */
 class CompanyFactory extends Factory
 {
     /**
      * Define the model's default state.
      *
      * @return array<string, mixed>
      */
     public function definition(): array
     {
         return [
             'name' => fake()->company(),
             'address' => fake()->address(),
             'email' => fake()->unique()->companyEmail(),
             'website' => fake()->url(),
             // Logo will be null by default or we can add a placeholder path if needed, 
             // but 'nullable' is fine.
         ];
     }
 }
