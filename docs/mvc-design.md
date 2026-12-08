Git: https://github.com/ipennywhite/QikChatsApp.git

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
