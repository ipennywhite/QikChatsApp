MVC Design Document — QikChatsApp

1. Application Overview

Name: QikChatsApp

Git: https://github.com/ipennywhite/QikChatsApp.git

About QikChatsApp: 

Purpose: QikChatsApp is a fast, topic-organized chat blog web application built with Laravel, where users can browse chat rooms or channels, publish quick chat-style blog posts or threads, post replies or comments, filter or sort discussions, and search by keyword.

Target Users: Community members, students, or topic contributors reading and posting short-form discussion threads without requiring login/authentication

Git: https://github.com/ipennywhite/QikChatsApp.git

Step-by-Step Roadmap for QikChatsApp

Step 1 (Current): MVC Design Document & Repo Setup (branch: 01-docs/mvc-design)

Define QikChatsApp's purpose, target users, entity/relationship design (UML/ERD), controller actions & routes, and UI view layout ideas.

Step 2: Starter Project & Master Blade Layout (branch: 02-feature/layout-architecture)

Set up the Laravel 10 starter project structure with MCAST starterpack and composer files, Bootstrap integration, master Blade layout (@extends, @section, @yield), and reusable components/partials.

Step 3: Database Migrations, Seeders & Eloquent Models (03-branch: feature/database-models)

Create migrations, foreign keys, model relationships, and sample seed data for QikChatsApp (e.g., Channels/Topics, Chat Posts/Threads, Replies/Messages, or Tags).

Step 4: Routes, Controllers, CRUD, Filtering & Sorting (branch: 04-feature/crud-routing)

Implement RESTful/SEO-friendly routes (e.g., slugs), controllers, full CRUD, and sorting/filtering.

Step 5: Validation, Security & Alerts (branch: 05-feature/validation-security)

Add client-side and server-side validation, CSRF protection, XSS/output safety, and Bootstrap alerts.

Step 6: Independent Enhancement & Polish (branch: 06-feature/independent-enhancement)

Build and document independently researched feature like live search/tag filtering, pinned/trending thread scoring, reaction counts, or export/summary logic.

Initialize Git inside QikChatsApp
Git init

Verify
Git status

Create branch 01
01_Branch: git checkout -b 01-docs/mvc-design

Verify Branch
Git branch

Link GitHub remote repository
git remote add origin 
git remote add origin https://github.com/ipennywhite/QikChatsApp.git

Check your remote
git remote -v

Save the MVC Design Document
git add docs/mvc-design.md
git commit -m "docs: add initial MVC design document for QikChatsApp"
git push -u origin 01-docs/mvc-design

2. Database & Eloquent Model Design (3 App Tables + 2+ Relationships)To satisfy Task 2 (at least three application tables/models excluding users, with at least two relationships):   channels (Channel model)id (PK), name (string), slug (string, unique), description (text, nullable), created_at, updated_atRelationship: hasMany(ChatPost::class) — one channel has many chat posts.chat_posts (ChatPost model)id (PK), channel_id (FK -> channels.id, cascade on delete), author_name (string), title (string), slug (string, unique), body (text), is_pinned (boolean, default false), created_at, updated_atRelationships: belongsTo(Channel::class) and hasMany(ChatReply::class) — each post belongs to one channel and has many replies.chat_replies (ChatReply model)id (PK), chat_post_id (FK -> chat_posts.id, cascade on delete), author_name (string), message (text), created_at, updated_atRelationship: belongsTo(ChatPost::class) — each reply belongs to one chat post.

3. Routes & Controller ResponsibilitiesUsing SEO-friendly slug-based URLs for posts/channels alongside RESTful actions:   ChannelControllerGET /channels (channels.index): List channels with post counts.GET /channels/{channel:slug} (channels.show): Display a single channel and its chat posts (supporting search, filter, and sort).ChatPostControllerGET / and GET /posts (posts.index): Main chat blog feed with keyword search (?q=), channel filter (?channel=), and sorting (?sort=latest|oldest|most_replied).GET /posts/create (posts.create): Show form to create a new chat post.POST /posts (posts.store): Validate and store a new chat post (generating a unique SEO-friendly slug).GET /posts/{post:slug} (posts.show): View a single chat post thread and its replies.GET /posts/{post:slug}/edit (posts.edit): Show form to edit an existing chat post.PUT/PATCH /posts/{post:slug} (posts.update): Validate and update the chat post.DELETE /posts/{post:slug} (posts.destroy): Delete a chat post (and cascade replies).ChatReplyControllerPOST /posts/{post:slug}/replies (replies.store): Validate and add a reply to a chat post.DELETE /replies/{reply} (replies.destroy): Remove a reply.

4. View & Blade Layout Structure
Master Layout (resources/views/layouts/app.blade.php): Bootstrap 5 layout with navigation bar, search bar/header slot, session alert partial (@include('partials.alerts')), @yield('content'), and footer.

Partials / Components: Post card partial, reply list/form partial, filter/sort bar partial, and Bootstrap alert partial.

Views:

posts/index.blade.php — Feed, search (q), channel filter, sort selector, and pagination.

posts/show.blade.php — Full post thread + replies list + new reply form.

posts/create.blade.php & posts/edit.blade.php — Create/edit post forms with client-side and server-side validation feedback.

channels/index.blade.php & channels/show.blade.php — Channel directory and channel-scoped post feed.

5. Search, Filtering, Validation & Security Plan
Search & Filtering: GET query params (q, channel, sort) applied conditionally in Eloquent query builder, preserving query strings via ->withQueryString().

Validation & Security: Form requests or controller validation rules, CSRF tokens (@csrf) on all state-changing forms, Blade {{ }} output escaping, and parameterized Eloquent queries.

Updates to Add to docs/mvc-design.md
1. Add users Table & Ownership Relationships
users (User model)

id (PK), name (string), email (string, unique), password (string, hashed), created_at, updated_at

Relationship: hasMany(ChatPost::class) — one user can create many chat posts.

Update chat_posts (ChatPost model)

Add user_id (FK -> users.id, cascade on delete)

Relationship: belongsTo(User::class) — each post belongs to its author.

2. Add Custom Session Auth & Ownership Routes/Rules
AuthController (Custom Session-Based)

GET /login (login.form): Show simple login/user-switch form.

POST /login (login.submit): Verify credentials with Hash::check(), store active_user_id in the Laravel session.

POST /logout (logout): Clear active_user_id from the session.

Ownership Rules on ChatPostController

Anyone can view posts (index, show).

Creating a post (store) assigns user_id from session('active_user_id').

edit, update, and destroy check that $post->user_id === session('active_user_id'); otherwise, block the action with an error alert or 403 response.

Commit the Update
git add docs/mvc-design.md
git commit -m "docs: add custom session login and post ownership to MVC design"
git push

change branch
git switch 01-docs/mvc-design

git add docs/mvc-design.md
git commit -m "docs: add migrations, Eloquent models, relationships to doc"
git push

Git Branch Setup for Step 2
git checkout -b 02-feature/database-models

1. Migrations to Create
 php artisan make:migration create_categories_table 
 php artisan make:migration create_chats_table 
 

 2. Eloquent Models to Create / Update
 php artisan make:model Category
 php artisan make:model Chat

 Migrate the tables
 php artisan migrate


 Create Controllers
 php artisan make: controller UserController
 php artisan make: controller ChatController
 php artisan make: controller CategoryController

git add app/Http/Controllers
04-feature/crud-routing
git commit -m "crud: Routes, Controllers, CRUD, Filtering & Sorting"
git push

git add app/Models/

git add app/database/migrations
git commit -m "feat: add migrations, Eloquent models, relationships"
git push -u origin 02-feature/database-models

change branch
git switch 01-docs/mvc-design

git add docs/mvc-design.md
git commit -m "docs: add migrations, Eloquent models, relationships to doc"
git push



