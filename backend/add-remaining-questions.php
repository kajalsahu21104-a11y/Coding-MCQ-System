<?php
include 'config.php';

// Sample questions for remaining courses
$questions = [
    // JavaScript (course_id=2)
    [2, 'JavaScript kaisa language hai?', 'Compiled', 'Interpreted', 'Both', 'None', 2],
    [2, 'Variable declare karne ke liye?', 'var', 'let', 'const', 'All', 4],
    [2, 'DOM ka full form?', 'Document Object Model', 'Data Object Model', 'Dynamic Object Model', 'Display Object Model', 1],
    [2, 'Array mein element add karne ke liye?', 'push()', 'pop()', 'shift()', 'unshift()', 1],
    [2, 'Comment kaise likhte hain?', '// comment', '/* comment */', '# comment', '-- comment', 1],
    [2, 'Function declare syntax?', 'function name()', 'def name()', 'fun name()', 'sub name()', 1],
    [2, 'Asynchronous code ke liye?', 'Promises', 'Callbacks', 'Async/await', 'All', 4],
    [2, 'Event listener add karne ke liye?', 'addEventListener', 'onClick', 'Both', 'None', 1],
    [2, 'JSON.parse() kya karta hai?', 'String to Object', 'Object to String', 'Array to Object', 'Object to Array', 1],
    [2, 'Local storage mein data store karne ke liye?', 'setItem', 'storeItem', 'saveItem', 'putItem', 1],

    // JAVA (course_id=4)
    [4, 'Java kaisa language hai?', 'Compiled & Interpreted', 'Only Compiled', 'Only Interpreted', 'Scripting', 1],
    [4, 'Class declare karne ke liye?', 'class Name', 'Class Name', 'define Name', 'struct Name', 1],
    [4, 'Main method signature?', 'public static void main(String[] args)', 'public void main(String args)', 'static void main(String[] args)', 'void main(String args)', 1],
    [4, 'String store karne ke liye?', 'int', 'String', 'char', 'boolean', 2],
    [4, 'Console mein print karne ke liye?', 'System.out.println()', 'print()', 'console.log()', 'echo()', 1],
    [4, 'Object create karne ke liye?', 'new ClassName()', 'ClassName()', 'create ClassName()', 'init ClassName()', 1],
    [4, 'Exception handle karne ke liye?', 'try-catch', 'if-else', 'switch', 'loop', 1],
    [4, 'Array declare syntax?', 'int[] arr', 'int arr[]', 'Both', 'None', 3],
    [4, 'Inheritance ke liye?', 'extends', 'implements', 'inherit', 'super', 1],
    [4, 'Interface mein methods?', 'Abstract', 'Concrete', 'Both', 'None', 1],

    // Angular (course_id=6)
    [6, 'Angular kaisa framework hai?', 'Frontend', 'Backend', 'Full-stack', 'Database', 1],
    [6, 'Component create karne ke liye?', 'ng generate component', 'ng create component', 'ng make component', 'ng add component', 1],
    [6, 'Data binding types?', 'One-way', 'Two-way', 'Both', 'None', 3],
    [6, 'Directive example?', '*ngIf', '*ngFor', '*ngSwitch', 'All', 4],
    [6, 'Service inject karne ke liye?', 'constructor', 'ngOnInit', 'ngAfterViewInit', 'ngOnDestroy', 1],
    [6, 'Routing ke liye?', 'RouterModule', 'HttpModule', 'FormsModule', 'BrowserModule', 1],
    [6, 'HTTP request ke liye?', 'HttpClient', 'HttpService', 'AjaxService', 'FetchService', 1],
    [6, 'Form validation ke liye?', 'Validators', 'FormControl', 'Both', 'None', 1],
    [6, 'Lifecycle hook?', 'ngOnInit', 'ngOnChanges', 'ngOnDestroy', 'All', 4],
    [6, 'Module declare karne ke liye?', '@NgModule', '@Module', '@Component', '@Directive', 1],

    // TypeScript (course_id=7)
    [7, 'TypeScript kya add karta hai JavaScript mein?', 'Types', 'Classes', 'Interfaces', 'All', 4],
    [7, 'Type declare karne ke liye?', ': type', 'as type', 'type:', 'typeof', 1],
    [7, 'Interface define karne ke liye?', 'interface Name', 'class Name', 'type Name', 'struct Name', 1],
    [7, 'Optional property ke liye?', '?', '!', '*', '@', 1],
    [7, 'Generic syntax?', '<T>', '[T]', '{T}', '(T)', 1],
    [7, 'Enum declare karne ke liye?', 'enum Name', 'const enum Name', 'Both', 'None', 3],
    [7, 'Union type syntax?', 'type | type', 'type & type', 'type + type', 'type - type', 1],
    [7, 'Class property access?', 'public', 'private', 'protected', 'All', 4],
    [7, 'Function type declare?', '(param: type) => returnType', 'function(param: type): returnType', 'Both', 'None', 3],
    [7, 'Type assertion ke liye?', 'as Type', '<Type>', 'Both', 'None', 3],

    // Vue JS (course_id=8)
    [8, 'Vue.js kaisa framework hai?', 'Progressive', 'Opinionated', 'Heavy', 'Lightweight', 1],
    [8, 'Vue instance create karne ke liye?', 'new Vue()', 'Vue.create()', 'createVue()', 'initVue()', 1],
    [8, 'Data property reactive banane ke liye?', 'this.data', 'this.$data', 'data()', 'reactive()', 1],
    [8, 'Directive example?', 'v-if', 'v-for', 'v-bind', 'All', 4],
    [8, 'Component register karne ke liye?', 'Vue.component', 'components option', 'Both', 'None', 3],
    [8, 'Computed property ke liye?', 'computed', 'methods', 'watch', 'data', 1],
    [8, 'Lifecycle hook?', 'mounted', 'created', 'updated', 'All', 4],
    [8, 'Event emit karne ke liye?', '$emit', 'emit', 'dispatch', 'trigger', 1],
    [8, 'Router ke liye?', 'vue-router', 'vue-route', 'router-vue', 'route-vue', 1],
    [8, 'State management ke liye?', 'Vuex', 'Redux', 'MobX', 'Pinia', 1],

    // Next JS (course_id=9)
    [9, 'Next.js kis par built hai?', 'React', 'Vue', 'Angular', 'Svelte', 1],
    [9, 'Page create karne ke liye?', 'pages/', 'components/', 'src/', 'app/', 1],
    [9, 'Server-side rendering?', 'SSR', 'SSG', 'ISR', 'All', 4],
    [9, 'API routes ke liye?', 'pages/api/', 'api/', 'server/', 'backend/', 1],
    [9, 'Image optimization ke liye?', 'next/image', 'img tag', 'picture tag', 'css', 1],
    [9, 'Static generation ke liye?', 'getStaticProps', 'getServerSideProps', 'getStaticPaths', 'All', 3],
    [9, 'Dynamic routing ke liye?', '[id].js', 'id.js', 'dynamic.js', 'route.js', 1],
    [9, 'Head tag manage karne ke liye?', 'next/head', 'react-helmet', 'Both', 'None', 1],
    [9, 'CSS modules ke liye?', '.module.css', '.css', '.scss', '.less', 1],
    [9, 'Deployment platform?', 'Vercel', 'Netlify', 'Heroku', 'All', 4],
];

$sql = "INSERT INTO questions (course_id, question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

foreach ($questions as $q) {
    $stmt->bind_param("isssssi", $q[0], $q[1], $q[2], $q[3], $q[4], $q[5], $q[6]);
    $stmt->execute();
}

echo "Remaining questions added successfully!";
