import { Component } from '@angular/core';
import { ChatService } from  '../../services/chat.service';
import { CommonModule} from '@angular/common';
import { FormsModule } from '@angular/forms'; // ✅ le bon import


@Component({
  standalone: true,
  selector: 'app-chat',
  templateUrl: './chat.component.html',
  imports: [CommonModule, FormsModule], // ✅ ajout

})
export class ChatComponent {
  messages: { role: string, content: string }[] = [];
  userInput: string = '';

  constructor(private chatService: ChatService) {}

  sendMessage() {
    if (!this.userInput.trim()) return;

    this.messages.push({ role: 'user', content: this.userInput });

    this.chatService.sendMessage(this.userInput).subscribe(res => {
      const reply = res.choices?.[0]?.message?.content || "No response";
      this.messages.push({ role: 'bot', content: reply });
    });

    this.userInput = '';
  }
}
