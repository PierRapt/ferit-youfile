# FERIT - Advanced Web Programming - Project

### Todo

- [ ] Import file
    - [ ] Upload page 
        - [ ] Enter name and description
        - [ ] Upload a file 
        - [ ] Encrypt the file that will be uploaded
        
- [ ] Show files
    - [ ] Home Page
        - [ ] Display all encrypted files
        - [ ] Link to file pages
    - [ ] File page
        - [ ] Display file's infos

- [ ] Edit the files
    - [ ] File page
        - [ ] Button to edit page if owner
    - [ ] Edit page
        - [ ] Can change file, name and description

- [ ] Delete the files
    - [ ] File page
        - [ ] Button to delete page if owner
    - [ ] Delete page
        - [ ] Confirmation suppresion

- [ ] Download files
    - [ ] Migration of tables
        - [ ] Update `files` (`nb_download`)
        - [ ] Create relations between tables (a user can download many files) 
    - [ ] File page
        - [ ] Download the file
        - [ ] Decrypt the file when download
    - [ ] Profile page
        - [ ] Download history

- [ ] User's Profile
    - [ ] Update `users` (`name`, `description`)
    - [ ] File page
        - [ ] Link to user page
    - [ ] Profile page
        - [ ] Can edit name and description
    - [ ] User page
        - [ ] Display all files uploaded by the user
        - [ ] Display user's name and description

- [ ] Comments
    - [ ] Migration of tables
        - [ ] Update `files` (`comments_xml`)
    - [ ] File page
        - [ ] Retrive comments from xml file
        - [ ] Can comment in a xml file
        - [ ] User can edit/delete their own comments

- [ ] Style
    - [ ] Root Page
        - [ ] Buttons Login and Register
    - [ ] Navbar
        - [ ] Logo
    
- [ ] Multi language
    - [ ] English
    - [ ] French
    - [ ] Croatian
    - [ ] Select Language on root page
    - [ ] Select Language on navbar

- [ ] Backup for the db
    - [ ] Create a script that backup the DB
    - [ ] Save the backup in a .txt file
    - [ ] Print correct data in the file
    - [ ] ZIP the .txt file
    - [ ] Task scheduling each hour

--- If time ---

- [ ] Following
    - [ ] Migration of tables
            - [ ] Create relations between tables (a user can follow many user) 
    - [ ] User page
        - [ ] Can follow a user
        - [ ] Display all users followed by the user

- [ ] Notifications
- [ ] Pictures profile and files
- [ ] Folders
- [ ] Search option
- [ ] Filters
- [ ] Appareance (Dark/Light)


### In progress

- [ ] Import file
    - [ ] Upload page 
        - [ ] Enter name and description
  
### Done

- [x] New Laravel name `youfiles`
- [x] Login and register
- [ ] Import file
    - [x] Migration of tables
        - [x] Create `files` (`id`, `name`, `description`, `link`,  `Upload_date`)
        - [x] Create relations between tables (a file has one owner)