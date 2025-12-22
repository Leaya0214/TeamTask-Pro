<?php

namespace Database\Factories;

use App\Models\Attachment;
use App\Models\Task;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attachment>
 */
class AttachmentFactory extends Factory
{
    protected $model = Attachment::class;

    public function definition(): array
    {
        $fileName = $this->faker->word() . '.' . $this->faker->fileExtension();
        
        return [
            'tenant_id' => Tenant::factory(),
            'attachable_type' => Task::class,
            'attachable_id' => Task::factory(),
            'file_name' => $fileName,
            'file_path' => 'attachments/' . $fileName,
            'file_size' => $this->faker->numberBetween(1000, 5000000), // bytes
            'file_type' => $this->faker->randomElement(['image', 'document', 'video', 'other']),
            'uploaded_by' => User::factory(),
        ];
    }
}
