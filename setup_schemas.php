<?php
$dir = __DIR__ . '/database/migrations/';
$files = scandir($dir);

$schemas = [
    'create_banners_table' => '$table->id();
            $table->string("title")->nullable();
            $table->string("subtitle")->nullable();
            $table->string("image");
            $table->string("link")->nullable();
            $table->boolean("status")->default(1);
            $table->integer("sort_order")->default(0);
            $table->timestamps();',
    
    'create_site_settings_table' => '$table->id();
            $table->string("key")->unique();
            $table->text("value")->nullable();
            $table->timestamps();',

    'create_facilities_table' => '$table->id();
            $table->string("title");
            $table->text("description")->nullable();
            $table->string("icon")->nullable();
            $table->string("image")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_infrastructures_table' => '$table->id();
            $table->string("title");
            $table->text("description")->nullable();
            $table->string("image")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_gallery_categories_table' => '$table->id();
            $table->string("name");
            $table->string("slug")->unique();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_galleries_table' => '$table->id();
            $table->foreignId("gallery_category_id")->constrained()->onDelete("cascade");
            $table->string("title")->nullable();
            $table->string("image_path");
            $table->enum("type", ["photo", "video"])->default("photo");
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_blog_categories_table' => '$table->id();
            $table->string("name");
            $table->string("slug")->unique();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_blogs_table' => '$table->id();
            $table->foreignId("blog_category_id")->constrained()->onDelete("cascade");
            $table->string("title");
            $table->string("slug")->unique();
            $table->longText("content");
            $table->string("image")->nullable();
            $table->string("meta_title")->nullable();
            $table->text("meta_description")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_events_table' => '$table->id();
            $table->string("title");
            $table->string("slug")->unique();
            $table->text("description")->nullable();
            $table->date("start_date");
            $table->date("end_date")->nullable();
            $table->string("time")->nullable();
            $table->string("location")->nullable();
            $table->string("image")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_testimonials_table' => '$table->id();
            $table->string("name");
            $table->string("designation")->nullable();
            $table->text("message");
            $table->string("image")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_faqs_table' => '$table->id();
            $table->string("question");
            $table->text("answer");
            $table->integer("sort_order")->default(0);
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_faculties_table' => '$table->id();
            $table->string("name");
            $table->string("designation");
            $table->string("image")->nullable();
            $table->text("description")->nullable();
            $table->string("facebook")->nullable();
            $table->string("twitter")->nullable();
            $table->string("linkedin")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_careers_table' => '$table->id();
            $table->string("title");
            $table->string("slug")->unique();
            $table->text("description");
            $table->string("experience_required")->nullable();
            $table->boolean("status")->default(1);
            $table->timestamps();',

    'create_admission_enquiries_table' => '$table->id();
            $table->string("student_name");
            $table->string("parent_name");
            $table->string("email")->nullable();
            $table->string("phone");
            $table->string("class_applied");
            $table->text("message")->nullable();
            $table->enum("status", ["pending", "contacted", "admitted", "rejected"])->default("pending");
            $table->timestamps();',
];

foreach ($files as $file) {
    if ($file === "." || $file === "..") continue;

    foreach ($schemas as $key => $schema) {
        if (strpos($file, $key) !== false) {
            $content = file_get_contents($dir . $file);
            // Replace $table->timestamps(); with schema
            $pattern = '/\$table->id\(\);[\s\S]*?\$table->timestamps\(\);/';
            $content = preg_replace($pattern, $schema, $content);
            file_put_contents($dir . $file, $content);
            echo "Updated $file\n";
        }
    }
}
echo "Done.";
