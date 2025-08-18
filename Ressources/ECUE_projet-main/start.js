const { exec } = require('child_process');

const commands = {
    backend: {
        command: 'php -S localhost:8000 -t backend',
        cwd: __dirname,
        color: '\x1b[36m', // Cyan
        name: 'Backend (PHP)',
    },
    frontend: {
        command: 'npm run dev',
        cwd: `${__dirname}/frontend`,
        color: '\x1b[35m', // Magenta
        name: 'Frontend (Vue)',
    },
};

function runCommand(name, config) {
    const process = exec(config.command, { cwd: config.cwd });

    process.stdout.on('data', (data) => {
        console.log(`${config.color}[${config.name}]\x1b[0m ${data.toString().trim()}`);
    });

    process.stderr.on('data', (data) => {
        console.error(`${config.color}[${config.name}]\x1b[31m ${data.toString().trim()}\x1b[0m`);
    });

    process.on('close', (code) => {
        console.log(`${config.color}[${config.name}]\x1b[0m exited with code ${code}`);
    });
}

console.log('\x1b[32m🚀 Démarrage des services...');

Object.keys(commands).forEach(name => {
    runCommand(name, commands[name]);
});

